<?php

declare(strict_types=1);

require_once
    dirname(__DIR__)
    . '/services/NodeStateService.php';

$consensusFile =
    dirname(__DIR__)
    . '/storage/consensus.json';

$consensus = [];

if (
    file_exists(
        $consensusFile
    )
) {

    $consensus =
        json_decode(
            file_get_contents(
                $consensusFile
            ),
            true
        ) ?? [];

}

?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="utf-8">

<title>
    NexLedger Node - Consensus
</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#111;
    color:#fff;
    padding:40px;
}

.card{
    background:#1b1b1b;
    border:1px solid #333;
    border-radius:12px;
    padding:20px;
    margin-bottom:20px;
}

.value{
    font-size:1.4rem;
    font-weight:bold;
}

.hash{
    font-family:monospace;
    word-break:break-all;
}

a{
    color:#4da3ff;
}

</style>

</head>

<body>

<h1>
    Consensus
</h1>

<p>

    <a href="/">
        ← Dashboard
    </a>

</p>

<div class="card">

    <div>
        Consensus %
    </div>

    <div class="value">

        <?= number_format(
            (float)(
                $consensus['consensus_percent']
                ?? 0
            ),
            2
        ) ?>%

    </div>

</div>

<div class="card">

    <div>
        Agreement Count
    </div>

    <div class="value">

        <?= number_format(
            (int)(
                $consensus['agreement_count']
                ?? 0
            )
        ) ?>

    </div>

</div>

<div class="card">

    <div>
        Peer Count
    </div>

    <div class="value">

        <?= number_format(
            (int)(
                $consensus['peer_count']
                ?? 0
            )
        ) ?>

    </div>

</div>

<div class="card">

    <div>
        Outlier Count
    </div>

    <div class="value">

        <?= number_format(
            (int)(
                $consensus['outlier_count']
                ?? 0
            )
        ) ?>

    </div>

</div>

<div class="card">

    <div>
        Majority Hash
    </div>

    <div class="hash">

        <?= htmlspecialchars(
            (string)(
                $consensus['majority_hash']
                ?? ''
            )
        ) ?>

    </div>

</div>

<div class="card">

    <div>
        Last Checked
    </div>

    <div class="value">

        <?=
            !empty(
                $consensus['last_checked']
            )
                ? date(
                    'Y-m-d H:i:s',
                    (int)
                    $consensus['last_checked']
                )
                : 'Never'
        ?>

    </div>

</div>

</body>
</html>