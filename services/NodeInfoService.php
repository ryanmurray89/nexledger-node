<?php

declare(strict_types=1);

final class NodeInfoService
{
    public static function load(
        string $nodeFile
    ): array {

        if (
            !file_exists(
                $nodeFile
            )
        ) {

            return [];

        }

        return json_decode(
            file_get_contents(
                $nodeFile
            ),
            true
        ) ?? [];

    }

    public static function save(
        string $nodeFile,
        array $data
    ): void {

        file_put_contents(
            $nodeFile,
            json_encode(
                $data,
                JSON_PRETTY_PRINT
            )
        );

    }
}