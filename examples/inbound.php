<?php

// Shows the last received messages and downloads the newest one's attachments: php examples/inbound.php
// Needs a key with the scope inbound:read, of an organization that takes part in the inbound preview.
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use Postilio\Enum\ErrorCode;
use Postilio\Exception\PermissionException;
use Postilio\Exception\PostilioException;

$postilio = postilio();

try {
    $messages = $postilio->listInboundMessages(limit: 5)->data;
} catch (PermissionException $e) {
    // insufficient_scope, or inbound_not_in_plan while the preview is invite-only
    echo "Skipped: {$e->getMessage()}", \PHP_EOL;
    exit(0);
}
foreach ($messages as $message) {
    // The From header is only to be trusted when DMARC passed.
    echo $message->receivedAt->format(DATE_ATOM), ' ', $message->from ?? 'no sender', $message->dmarc === 'pass' ? '' : ' (unverified)', \PHP_EOL;
}
if ($messages === []) {
    exit(0);
}

$newest = $postilio->getInboundMessage($messages[0]->id);
foreach ($newest->content->attachments ?? [] as $attachment) {
    try {
        $bytes = $postilio->getInboundAttachment($newest->id, $attachment->index);
        // Nothing is scanned for viruses, and the file name is the sender's: never use it as a path.
        echo "Attachment {$attachment->index}: ", strlen($bytes), ' bytes', \PHP_EOL;
    } catch (PostilioException $e) {
        if ($e->error() !== ErrorCode::InboundContentDeleted) {
            throw $e;
        }
        echo 'The content is gone; never retry that.', \PHP_EOL;
    }
}
