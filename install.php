<?php

declare(strict_types=1);

echo "NexLedger Node Installer\n\n";

function shouldReplace(
    string $file
): bool {

    if (
        !file_exists(
            $file
        )
    ) {
        return true;
    }

    $dangerousFiles = [
        'ledger.json',
        'state.json',
        'peers.json',
        'consensus.json'
    ];

    if (
        in_array(
            basename($file),
            $dangerousFiles,
            true
        )
    ) {

        echo PHP_EOL;
        echo "WARNING: Replacing "
            . basename($file)
            . " will overwrite existing node data."
            . PHP_EOL;

        echo "Continue? (y/N): ";

    } else {

        echo
            basename($file)
            . " already exists. Replace? (y/N): ";

    }

    $response =
        trim(
            strtolower(
                fgets(STDIN)
            )
        );

    return $response === 'y';

}

$storageDir =
    __DIR__
    . '/storage';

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

    echo "[OK] storage directory created\n";

}

$files = [

    $storageDir . '/state.json' => [
        'height' => 0,
        'latest_hash' => '',
        'verified_at' => 0
    ],

    $storageDir . '/ledger.json' => [
        'last_verified_sequence' => 0,
        'verified_entries' => 0,
        'failed_entries' => 0,
        'verification_status' => 'unknown',
        'last_verified_at' => 0,
        'entries' => []
    ],

    $storageDir . '/peers.json' => [],

    $storageDir . '/consensus.json' => [
        'consensus_percent' => 0,
        'agreement_count' => 0,
        'peer_count' => 0,
        'majority_hash' => '',
        'outlier_count' => 0,
        'last_checked' => 0
    ]

];

foreach (
    $files as $file => $contents
) {

    if (
        shouldReplace(
            $file
        )
    ) {

        file_put_contents(
            $file,
            json_encode(
                $contents,
                JSON_PRETTY_PRINT
                | JSON_UNESCAPED_SLASHES
            )
        );

        echo
            "[OK] "
            . basename(
                $file
            )
            . "\n";

    } else {

        echo
            "[SKIP] "
            . basename(
                $file
            )
            . "\n";

    }

}

$configFile =
    __DIR__
    . '/config.json';

if (
    shouldReplace(
        $configFile
    )
) {

    file_put_contents(
        $configFile,
        json_encode(
            [
                'api_url' =>
                    'https://nexledger.nexlabs.studio',

                'api_key' =>
                    'REPLACE_WITH_NODE_KEY',

                'heartbeat_interval' =>
                    60,

                'node_url' =>
                    ''
            ],
            JSON_PRETTY_PRINT
            | JSON_UNESCAPED_SLASHES
        )
    );

    echo
        "[OK] config.json created\n";

} else {

    echo
        "[SKIP] config.json\n";

}

$nodeFile =
    $storageDir
    . '/node.json';

if (
    shouldReplace(
        $nodeFile
    )
) {

    file_put_contents(
        $nodeFile,
        json_encode(
            [
                'node_name' =>
                    'my_node',

                'version' =>
                    '1.0.0',

                'description' =>
                    ''
            ],
            JSON_PRETTY_PRINT
            | JSON_UNESCAPED_SLASHES
        )
    );

    echo
        "[OK] node.json created\n";

} else {

    echo
        "[SKIP] node.json\n";

}

echo PHP_EOL;
echo "Installation Complete" . PHP_EOL;