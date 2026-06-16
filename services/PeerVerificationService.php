<?php

declare(strict_types=1);

final class PeerVerificationService
{
    public static function verify(
        string $peerFile,
        string $consensusFile,
        callable $apiGet,
        string $localHash
    ): array {

        if (
            !file_exists(
                $peerFile
            )
        ) {

            return [];

        }

        $peers =
            json_decode(
                file_get_contents(
                    $peerFile
                ),
                true
            ) ?? [];

        $hashes = [];

        $agreementCount = 0;

        foreach (
            $peers as $peer
        ) {

            $nodeUrl =
                trim(
                    (string)(
                        $peer['node_url']
                        ?? ''
                    )
                );

            if (
                $nodeUrl === ''
            ) {
                continue;
            }

            $response =
                $apiGet(
                    rtrim(
                        $nodeUrl,
                        '/'
                    )
                    . '/status.php'
                );

            if (
                !isset(
                    $response['data']['hash']
                )
            ) {
                continue;
            }

            $hash =
                (string)
                $response['data']['hash'];

            $hashes[] =
                $hash;

            if (
                $hash ===
                $localHash
            ) {

                $agreementCount++;

            }

        }

        $peerCount =
            count(
                $hashes
            );

        $consensusPercent =
            $peerCount > 0
                ? round(
                    (
                        $agreementCount
                        /
                        $peerCount
                    ) * 100,
                    2
                )
                : 0;

        $hashCounts =
            array_count_values(
                $hashes
            );

        arsort(
            $hashCounts
        );

        $majorityHash =
            array_key_first(
                $hashCounts
            ) ?: '';

        $outlierCount =
            $peerCount
            -
            (
                $hashCounts[
                    $majorityHash
                ]
                ?? 0
            );

        $result = [

            'consensus_percent' =>
                $consensusPercent,

            'agreement_count' =>
                $agreementCount,

            'peer_count' =>
                $peerCount,

            'majority_hash' =>
                $majorityHash,

            'outlier_count' =>
                $outlierCount,

            'last_checked' =>
                time()

        ];

        file_put_contents(
            $consensusFile,
            json_encode(
                $result,
                JSON_PRETTY_PRINT
            )
        );

        return $result;

    }
}