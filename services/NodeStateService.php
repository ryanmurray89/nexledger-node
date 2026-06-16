<?php

declare(strict_types=1);

final class NodeStateService
{
    public static function initialize(
        string $storageDir
    ): void {

        if (
            !is_dir(
                $storageDir
            )
        ) {

            mkdir(
                $storageDir,
                0777,
                true
            );

        }

        $stateFile =
            $storageDir
            . '/state.json';

        $ledgerFile =
            $storageDir
            . '/ledger.json';

        if (
            !file_exists(
                $stateFile
            )
        ) {

            file_put_contents(
                $stateFile,
                json_encode(
                    [
                        'height' => 0,
                        'latest_hash' => '',
                        'verified_at' => 0
                    ],
                    JSON_PRETTY_PRINT
                )
            );

        }

        if (
            !file_exists(
                $ledgerFile
            )
        ) {

            file_put_contents(
                $ledgerFile,
                json_encode(
                    [
                        'last_verified_sequence' => 0,
                        'verified_entries' => 0,
                        'failed_entries' => 0,
                        'verification_status' => 'unknown',
                        'last_verified_at' => 0,
                        'entries' => []
                    ],
                    JSON_PRETTY_PRINT
                )
            );

        }

    }

    public static function loadState(
        string $stateFile
    ): array {

        return json_decode(
            file_get_contents(
                $stateFile
            ),
            true
        ) ?? [];

    }

    public static function saveState(
        string $stateFile,
        array $state
    ): void {

        file_put_contents(
            $stateFile,
            json_encode(
                $state,
                JSON_PRETTY_PRINT
            )
        );

    }

    public static function loadLedger(
        string $ledgerFile
    ): array {

        return json_decode(
            file_get_contents(
                $ledgerFile
            ),
            true
        ) ?? [];

    }

    public static function saveLedger(
        string $ledgerFile,
        array $ledger
    ): void {

        file_put_contents(
            $ledgerFile,
            json_encode(
                $ledger,
                JSON_PRETTY_PRINT
            )
        );

    }
}