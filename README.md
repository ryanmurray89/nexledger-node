# NexLedger Node v1

## Overview

NexLedger Node is an independent ledger verification node for the NexLedger network.

The node maintains its own local copy of the public ledger, verifies all ledger entries, validates chain integrity, stores independent records, and participates in network consensus verification.

NexLedger Nodes do not create blocks, mine, stake, or process financial transactions. Their purpose is independent verification and public auditability.

---

## Requirements

* PHP 8.0 or newer
* Internet connection
* Valid NexLedger Node API Key
* Windows, Linux, or macOS

---

## Installation

Extract the NexLedger Node package.

Run the installer:

### Windows

```bash
C:\xampp\php\php.exe install.php
```

### Linux

```bash
php install.php
```

The installer will automatically create:

```text
storage/
├─ state.json
├─ ledger.json
├─ peers.json
├─ consensus.json
├─ node.json
```

---

## Configuration

### config.json

Edit:

```json
{
    "api_url": "https://nexledger.nexlabs.studio",
    "api_key": "YOUR_NODE_API_KEY",
    "heartbeat_interval": 60,
    "node_url": ""
}
```

#### Configuration Options

| Setting            | Description                            |
| ------------------ | -------------------------------------- |
| api_url            | NexLedger API endpoint                 |
| api_key            | Node API key                           |
| heartbeat_interval | Seconds between synchronization cycles |
| node_url           | Public URL of the node (optional)      |

---

### storage/node.json

Edit:

```json
{
    "node_name": "my_node",
    "version": "1.0.0",
    "description": ""
}
```

#### Node Settings

| Setting     | Description               |
| ----------- | ------------------------- |
| node_name   | Friendly node name        |
| version     | Node software version     |
| description | Optional node description |

---

## Running The Node

### Windows

```bash
C:\xampp\php\php.exe node.php
```

### Linux

```bash
php node.php
```

Expected output:

```text
NexLedger Node Started
2026-06-15 22:30:56 {"success":true,...}
```

The node will:

* Sync new ledger entries
* Verify payload hashes
* Verify entry hashes
* Verify chain integrity
* Discover peers
* Calculate consensus
* Report status to NexLedger

---

## Local Dashboard

Start the built-in PHP web server.

### Windows

```bash
C:\xampp\php\php.exe -S localhost:8844 -t web
```

### Linux

```bash
php -S localhost:8844 -t web
```

Open:

```text
http://localhost:8844
```

---

## Dashboard Pages

### Dashboard

```text
http://localhost:8844/
```

Displays:

* Node information
* Ledger status
* Verification status
* Latest ledger hash
* Recent verified entries

---

### Status Endpoint

```text
http://localhost:8844/status.php
```

JSON endpoint used by peers and monitoring systems.

Example:

```json
{
    "success": true,
    "data": {
        "height": 3,
        "hash": "abc123...",
        "verification_status": "verified"
    }
}
```

---

### Consensus Dashboard

```text
http://localhost:8844/consensus.php
```

Displays:

* Consensus percentage
* Agreement count
* Peer count
* Majority hash
* Outlier count
* Last checked timestamp

---

## Storage Files

### state.json

Stores current node state.

```text
Current Height
Latest Hash
Last Verification Timestamp
```

---

### ledger.json

Stores verified ledger entries.

```text
Verified Entries
Failed Entries
Verification Status
Ledger History
```

---

### peers.json

Stores discovered network peers.

---

### consensus.json

Stores calculated consensus information.

---

### node.json

Stores local node metadata.

---

## Security Notes

NexLedger Nodes independently verify ledger integrity before accepting entries.

Verification includes:

* Payload hash verification
* Entry hash verification
* Chain linkage verification
* Consensus comparison

Nodes that fail verification will report an invalid status.

---

## Public Accessibility

Peer-to-peer consensus requires nodes to be publicly reachable.

If your node is behind a firewall or home router, peer verification may not be possible until:

* Port forwarding is configured
* A reverse proxy is configured
* The node is hosted on a VPS

The node will continue functioning as an independent verifier even without peer accessibility.

---

## Purpose

The purpose of NexLedger Node is to provide independent verification of the NexLedger public ledger.

By allowing third parties to maintain and verify their own copies of ledger data, NexLedger improves transparency, auditability, and trust across the network.
