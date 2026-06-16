<?php

declare(strict_types=1);

header(
    'Content-Type: application/json'
);

require_once
    dirname(__DIR__)
    . '/services/NodeStateService.php';

$storageDir =
    dirname(__DIR__)
    . '/storage';

$stateFile =
    $storageDir
    . '/state.json';

$ledgerFile =
    $storageDir
    . '/ledger.json';

$nodeFile =
    $storageDir
    . '/node.json';

$state =
    NodeStateService::loadState(
        $stateFile
    );

$ledger =
    NodeStateService::loadLedger(
        $ledgerFile
    );

$node = [];

if (
    file_exists(
        $nodeFile
    )
) {

    $node =
        json_decode(
            file_get_contents(
                $nodeFile
            ),
            true
        ) ?? [];

}

echo json_encode(
    [
        'success' => true,

        'data' => [

            'node_name' =>
                (string)(
                    $node['node_name']
                    ?? 'unknown'
                ),

            'version' =>
                (string)(
                    $node['version']
                    ?? 'unknown'
                ),

            'height' =>
                (int)(
                    $state['height']
                    ?? 0
                ),

            'hash' =>
                (string)(
                    $state['latest_hash']
                    ?? ''
                ),

            'verification_status' =>
                (string)(
                    $ledger['verification_status']
                    ?? 'unknown'
                ),

            'last_verified_sequence' =>
                (int)(
                    $ledger['last_verified_sequence']
                    ?? 0
                ),

            'verified_entries' =>
                (int)(
                    $ledger['verified_entries']
                    ?? 0
                ),

            'failed_entries' =>
                (int)(
                    $ledger['failed_entries']
                    ?? 0
                ),

            'last_verified_at' =>
                (int)(
                    $ledger['last_verified_at']
                    ?? 0
                )

        ]

    ],
    JSON_PRETTY_PRINT
);