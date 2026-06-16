<?php

declare(strict_types=1);

final class SyncService
{
    public static function sync(
        array &$ledger,
        array $config,
        callable $apiGet,
        string $verificationStatus = 'verified'
    ): array {

        $lastVerifiedSequence =
            (int)(
                $ledger['last_verified_sequence']
                ?? 0
            );

        $sync = $apiGet(
            rtrim(
                $config['api_url'],
                '/'
            )
            . '/api/v1/node-sync?since='
            . $lastVerifiedSequence,
            $config['api_key']
        );

        if (
            !isset(
                $sync['data']['entries']
            )
            ||
            !is_array(
                $sync['data']['entries']
            )
        ) {

            return [
                'ledger' => $ledger,
                'last_verified_sequence' =>
                    $lastVerifiedSequence,
                'verification_status' =>
                    $verificationStatus
            ];

        }

        foreach (
            $sync['data']['entries']
            as $entry
        ) {

            $payloadJson =
                (string)(
                    $entry['payload_json']
                    ?? ''
                );

            $calculatedPayloadHash =
                hash(
                    'sha256',
                    $payloadJson
                );

            if (
                $calculatedPayloadHash
                !==
                $entry['payload_hash']
            ) {

                $ledger['failed_entries']++;

                $verificationStatus =
                    'failed';

                break;

            }

            $calculatedEntryHash =
                hash(
                    'sha256',
                    $entry['prev_entry_hash']
                    .
                    $entry['payload_hash']
                    .
                    $entry['type']
                );

            if (
                $calculatedEntryHash
                !==
                $entry['entry_hash']
            ) {

                $ledger['failed_entries']++;

                $verificationStatus =
                    'failed';

                break;

            }

            $previous =
                end(
                    $ledger['entries']
                );

            if (
                !empty(
                    $previous
                )
                &&
                $entry['prev_entry_hash']
                !==
                $previous['entry_hash']
            ) {

                $ledger['failed_entries']++;

                $verificationStatus =
                    'failed';

                break;

            }

            $ledger['entries'][] =
                $entry;

            $ledger['verified_entries']++;

            $ledger['verification_status'] =
                'verified';

            $ledger['last_verified_at'] =
                time();

            $lastVerifiedSequence =
                (int)
                $entry['sequence'];

        }

        $ledger['last_verified_sequence'] =
            $lastVerifiedSequence;

        return [
            'ledger' => $ledger,
            'last_verified_sequence' =>
                $lastVerifiedSequence,
            'verification_status' =>
                $verificationStatus
        ];

    }
}