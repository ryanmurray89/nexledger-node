<?php

declare(strict_types=1);

final class DiscoveryService
{
    public static function discover(
        array $config,
        string $peerFile,
        callable $apiGet
    ): int {

        $response =
            $apiGet(
                rtrim(
                    $config['api_url'],
                    '/'
                )
                . '/api/v1/peers'
            );

        if (
            !isset(
                $response['data']['nodes']
            )
        ) {

            return 0;

        }

        $peers =
            $response['data']['nodes'];

        file_put_contents(
            $peerFile,
            json_encode(
                $peers,
                JSON_PRETTY_PRINT
            )
        );

        return count(
            $peers
        );

    }
}