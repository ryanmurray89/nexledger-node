<?php

declare(strict_types=1);

require_once
    __DIR__
    . '/services/SyncService.php';

require_once
    __DIR__
    . '/services/HeartbeatService.php';

require_once
    __DIR__
    . '/services/NodeStateService.php';

require_once
    __DIR__
    . '/services/DiscoveryService.php';   

require_once
    __DIR__
    . '/services/PeerVerificationService.php';

    if (
    !file_exists(
        __DIR__ . '/config.json'
    )
) {
    exit(
        "config.json not found\n"
    );
}

$config = json_decode(
    file_get_contents(
        __DIR__ . '/config.json'
    ),
    true
);

if (
    !is_array($config)
) {
    exit(
        "Invalid config.json\n"
    );
}

$storageDir =
    __DIR__
    . '/storage';

$stateFile =
    $storageDir
    . '/state.json';

$ledgerFile =
    $storageDir
    . '/ledger.json';

NodeStateService::initialize(
    $storageDir
);

$peerFile =
    $storageDir
    . '/peers.json';

$consensusFile =
    $storageDir
    . '/consensus.json';    

function apiGet(
    string $url,
    ?string $apiKey = null
): array {

    $headers = [];

    if (
        $apiKey !== null
    ) {

        $headers[] =
            'Authorization: Bearer '
            . $apiKey;

    }

    $context =
        stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => implode(
                    "\r\n",
                    $headers
                ),
                'ignore_errors' => true,
                'timeout' => 15
            ]
        ]);

    $response =
        @file_get_contents(
            $url,
            false,
            $context
        );

    if (
        $response === false
    ) {
        return [];
    }

    return json_decode(
        $response,
        true
    ) ?? [];

}

function apiPost(
    string $url,
    string $apiKey,
    array $payload
): void {

    $context =
        stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' =>
                    "Content-Type: application/json\r\n" .
                    "Authorization: Bearer {$apiKey}\r\n",
                'content' => json_encode(
                    $payload
                ),
                'ignore_errors' => true,
                'timeout' => 15
            ]
        ]);

    $response =
        @file_get_contents(
            $url,
            false,
            $context
        );

    echo
        date(
            'Y-m-d H:i:s'
        )
        . ' '
        . (
            $response
            ?: 'Request Failed'
        )
        . PHP_EOL;

}

echo
    "NexLedger Node Started\n";

while (true) {

    $start =
        microtime(
            true
        );

    $state = apiGet(
        rtrim(
            $config['api_url'],
            '/'
        )
        . '/api/v1/network-state'
    );

    if (
        !isset(
            $state['data']
        )
    ) {

        echo
            date(
                'Y-m-d H:i:s'
            )
            . " Unable to reach network\n";

        sleep(
            (int)(
                $config['heartbeat_interval']
                ?? 60
            )
        );

        continue;

    }

    $previousState =
        NodeStateService::loadState(
            $stateFile
        );

    $verificationStatus =
        'verified';

    if (
        !empty(
            $previousState['latest_hash']
        )
    ) {

        if (
            (int)
            $state['data']['height']
            <
            (int)
            $previousState['height']
        ) {

            $verificationStatus =
                'failed';

        }

        if (
            (int)
            $state['data']['height']
            ===
            (int)
            $previousState['height']
            &&
            (string)
            $state['data']['latest_hash']
            !==
            (string)
            $previousState['latest_hash']
        ) {

            $verificationStatus =
                'failed';

        }

    }

    $ledger =
        NodeStateService::loadLedger(
            $ledgerFile
        );

    if (
        !is_array(
            $ledger
        )
    ) {

        $ledger = [
            'last_verified_sequence' => 0,
            'verified_entries' => 0,
            'failed_entries' => 0,
            'verification_status' => 'unknown',
            'last_verified_at' => 0,
            'entries' => []
        ];

    }

    $result =
        SyncService::sync(
            $ledger,
            $config,
            'apiGet',
            $verificationStatus
        );

    $ledger =
        $result['ledger'];

    $lastVerifiedSequence =
        $result['last_verified_sequence'];

    $verificationStatus =
        $result['verification_status'];

    NodeStateService::saveLedger(
        $ledgerFile,
        $ledger
    );

    $latency =
        (int)(
            (
                microtime(
                    true
                )
                - $start
            ) * 1000
        );

    $peerCount =
    DiscoveryService::discover(
        $config,
        $peerFile,
        'apiGet'
    );

    $consensus =
    PeerVerificationService::verify(
        $peerFile,
        $consensusFile,
        'apiGet',
        (string)(
            $state['data']['latest_hash']
            ?? ''
        )
    );

    echo
    date(
        'Y-m-d H:i:s'
    )
    . ' Consensus: '
    . (
        $consensus['consensus_percent']
        ?? 0
    )
    . '%'
    . PHP_EOL;

echo
    date(
        'Y-m-d H:i:s'
    )
    . " Peers: "
    . $peerCount
    . PHP_EOL;    

    HeartbeatService::send(
        $config,
        $state,
        $verificationStatus,
        $lastVerifiedSequence,
        $latency,
        'apiPost'
    );

    NodeStateService::saveState(
        $stateFile,
        [
            'height' =>
                (int)
                $state['data']['height'],

            'latest_hash' =>
                (string)
                $state['data']['latest_hash'],

            'verified_at' =>
                time()
        ]
    );

    sleep(
        (int)(
            $config['heartbeat_interval']
            ?? 60
        )
    );

}