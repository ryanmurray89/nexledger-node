<?php

declare(strict_types=1);

final class PeerService
{
    public static function load(
        string $peerFile
    ): array {

        if (
            !file_exists(
                $peerFile
            )
        ) {

            return [];

        }

        return json_decode(
            file_get_contents(
                $peerFile
            ),
            true
        ) ?? [];

    }

    public static function save(
        string $peerFile,
        array $peers
    ): void {

        file_put_contents(
            $peerFile,
            json_encode(
                array_values(
                    $peers
                ),
                JSON_PRETTY_PRINT
            )
        );

    }

    public static function addPeer(
        string $peerFile,
        array $peer
    ): void {

        $peers = self::load(
            $peerFile
        );

        foreach (
            $peers as $existing
        ) {

            if (
                (
                    $existing['node_id']
                    ?? ''
                )
                ===
                (
                    $peer['node_id']
                    ?? ''
                )
            ) {

                return;

            }

        }

        $peers[] = $peer;

        self::save(
            $peerFile,
            $peers
        );

    }

    public static function removePeer(
        string $peerFile,
        string $nodeId
    ): void {

        $peers = self::load(
            $peerFile
        );

        $peers = array_filter(
            $peers,
            static fn (
                array $peer
            ): bool =>
                (
                    $peer['node_id']
                    ?? ''
                ) !== $nodeId
        );

        self::save(
            $peerFile,
            $peers
        );

    }

    public static function findPeer(
        string $peerFile,
        string $nodeId
    ): ?array {

        $peers = self::load(
            $peerFile
        );

        foreach (
            $peers as $peer
        ) {

            if (
                (
                    $peer['node_id']
                    ?? ''
                )
                ===
                $nodeId
            ) {

                return $peer;

            }

        }

        return null;

    }

    public static function count(
        string $peerFile
    ): int {

        return count(
            self::load(
                $peerFile
            )
        );

    }
}