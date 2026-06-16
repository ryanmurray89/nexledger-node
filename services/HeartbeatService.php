<?php

declare(strict_types=1);

final class HeartbeatService
{
    public static function send(
        array $config,
        array $state,
        string $verificationStatus,
        int $lastVerifiedSequence,
        int $latency,
        callable $apiPost
    ): void {

        $apiPost(
            rtrim(
                $config['api_url'],
                '/'
            )
            . '/api/v1/heartbeat',

            $config['api_key'],

            [
                'height' =>
                    (int)
                    $state['data']['height'],

                'hash' =>
                    (string)
                    $state['data']['latest_hash'],

                'node_url' =>
                    (string)(
                        $config['node_url']
                        ?? ''
                    ),

                'peer_count' => 0,

                'connected_nodes' => 0,

                'version' => '1.0.0',

                'verification_status' =>
                    $verificationStatus,

                'last_verified_sequence' =>
                    $lastVerifiedSequence,

                'latency_ms' =>
                    $latency
            ]
        );

    }
}