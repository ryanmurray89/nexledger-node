<?php

declare(strict_types=1);

require_once
    dirname(__DIR__)
    . '/services/NodeStateService.php';

require_once
    dirname(__DIR__)
    . '/services/NodeInfoService.php';    

function e(
    string $value
): string {

    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        'UTF-8'
    );

}

$stateFile =
    dirname(__DIR__)
    . '/storage/state.json';

$ledgerFile =
    dirname(__DIR__)
    . '/storage/ledger.json';

$state =
    NodeStateService::loadState(
        $stateFile
    );

$ledger =
    NodeStateService::loadLedger(
        $ledgerFile
    );
 
$entries =
    array_reverse(
        $ledger['entries']
        ?? []
    );

$entries =
    array_slice(
        $entries,
        0,
        10
    );    

$nodeFile =
    dirname(__DIR__)
    . '/storage/node.json';

$node =
    NodeInfoService::load(
        $nodeFile
    );    

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1"
>

<title>
    NexLedger Node
</title>

<style>

*{
    box-sizing:border-box;
}

body{
    margin:0;
    padding:40px;
    background:#0b0f1a;
    color:#ffffff;
    font-family:Arial,sans-serif;
}

h1{
    margin-top:0;
    margin-bottom:30px;
}

.grid{
    display:grid;
    grid-template-columns:
        repeat(
            auto-fit,
            minmax(250px,1fr)
        );
    gap:20px;
}

.card{
    background:#131a2b;
    border:1px solid #27324d;
    border-radius:12px;
    padding:20px;
}

.label{
    font-size:.9rem;
    color:#8ea3d6;
    margin-bottom:10px;
}

.value{
    font-size:1.5rem;
    font-weight:bold;
}

.hash{
    font-family:monospace;
    word-break:break-all;
    line-height:1.6;
}

.status-verified{
    color:#44d17a;
}

.status-failed{
    color:#ff6464;
}

.status-unknown{
    color:#ffc857;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    margin-bottom:30px;
    flex-wrap:wrap;
}

.subtitle{
    color:#8ea3d6;
    margin-top:6px;
}

.nav{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
}

.nav-link{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:10px 18px;
    border-radius:10px;
    background:#131a2b;
    border:1px solid #27324d;
    color:#ffffff;
    text-decoration:none;
    transition:.2s;
}

.nav-link:hover{
    background:#1d2740;
    border-color:#4b6cb7;
}

</style>

</head>

<body>

<div class="header">

    <div>

        <h1>
            NexLedger Node
        </h1>

        <div class="subtitle">
            Independent Ledger Verification Node
        </div>

    </div>

    <div class="nav">

        <a
            href="/"
            class="nav-link"
        >
            Dashboard
        </a>

        <a
            href="/consensus.php"
            class="nav-link"
        >
            Consensus
        </a>

        <a
            href="/status.php"
            class="nav-link"
            target="_blank"
        >
            Status API
        </a>

    </div>

</div>

<div class="card">

    <div class="label">
        Node Information
    </div>

    <p>

        <strong>
            Name:
        </strong>

        <?= e(
            (string)(
                $node['node_name']
                ?? 'Unknown'
            )
        ) ?>

    </p>

    <p>

        <strong>
            Version:
        </strong>

        <?= e(
            (string)(
                $node['version']
                ?? '-'
            )
        ) ?>

    </p>

    <p>

        <strong>
            API Endpoint:
        </strong>

        <?= e(
            (string)(
                $node['api_url']
                ?? '-'
            )
        ) ?>

    </p>

</div>
<br>

<div class="grid">

    <div class="card">

        <div class="label">
            Verification Status
        </div>

        <div
            class="value status-<?= e(
                strtolower(
                    (string)(
                        $ledger['verification_status']
                        ?? 'unknown'
                    )
                )
            ) ?>"
        >

            <?= e(
                (string)(
                    $ledger['verification_status']
                    ?? 'unknown'
                )
            ) ?>

        </div>

    </div>

    <div class="card">

        <div class="label">
            Ledger Height
        </div>

        <div class="value">

            <?= number_format(
                (int)(
                    $state['height']
                    ?? 0
                )
            ) ?>

        </div>

    </div>

    <div class="card">

        <div class="label">
            Last Verified Sequence
        </div>

        <div class="value">

            <?= number_format(
                (int)(
                    $ledger['last_verified_sequence']
                    ?? 0
                )
            ) ?>

        </div>

    </div>

    <div class="card">

        <div class="label">
            Verified Entries
        </div>

        <div class="value">

            <?= number_format(
                (int)(
                    $ledger['verified_entries']
                    ?? 0
                )
            ) ?>

        </div>

    </div>

    <div class="card">

        <div class="label">
            Failed Entries
        </div>

        <div class="value">

            <?= number_format(
                (int)(
                    $ledger['failed_entries']
                    ?? 0
                )
            ) ?>

        </div>

    </div>

    <div class="card">

        <div class="label">
            Last Verified At
        </div>

        <div class="value" style="font-size:1rem;">

            <?= !empty(
                $ledger['last_verified_at']
            )
                ? date(
                    'Y-m-d H:i:s',
                    (int)
                    $ledger['last_verified_at']
                )
                : '-'
            ?>

        </div>

    </div>

</div>

<br>

<div class="card">

    <div class="label">
        Latest Ledger Hash
    </div>

    <div class="hash">

        <?= e(
            (string)(
                $state['latest_hash']
                ?? ''
            )
        ) ?>

    </div>

</div>

<br>

<div class="card">

    <div class="label">
        Recent Verified Entries
    </div>

    <?php if (empty($entries)): ?>

        <p>
            No entries verified.
        </p>

    <?php else: ?>

        <table
            style="
                width:100%;
                border-collapse:collapse;
            "
        >

            <thead>

                <tr>

                    <th align="left">
                        Sequence
                    </th>

                    <th align="left">
                        Type
                    </th>

                    <th align="left">
                        Asset
                    </th>

                </tr>

            </thead>

            <tbody>

                <?php foreach (
                    $entries as $entry
                ): ?>

                    <tr>

                        <td>
                            <?= number_format(
                                (int)
                                $entry['sequence']
                            ) ?>
                        </td>

                        <td>
                            <?= e(
                                (string)
                                $entry['type']
                            ) ?>
                        </td>

                        <td>
                            <?= e(
                                (string)(
                                    $entry['asset_name']
                                    ?? '-'
                                )
                            ) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</div>

</body>

</html>