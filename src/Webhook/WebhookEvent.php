<?php

declare(strict_types=1);

namespace Postilio\Webhook;

use Postilio\Internal\Json;

/** The body of a webhook delivery. Verify it with WebhookVerifier before you parse it. */
final class WebhookEvent
{
    private const INBOUND_RECEIVED = 'inbound.received.v1';

    public function __construct(
        /** The versioned event type, such as `email.delivered.v1` or `webhook.test.v1`. */
        public readonly string $type,
        /** When the delivery was created. */
        public readonly \DateTimeImmutable $timestamp,
        /** What happened to an email, or the test event's fields; empty for an `inbound.received.v1` event. */
        public readonly WebhookEventData $data,
        /** The received message of an `inbound.received.v1` event; null for every other type. */
        public readonly ?InboundReceivedData $inbound = null,
    ) {}

    /**
     * Reads a delivery's raw body; fields added later are ignored.
     *
     * @throws \UnexpectedValueException The body is not a webhook event.
     */
    public static function parse(string $body): self
    {
        $data = Json::decode($body);
        $type = Json::string($data, 'type');
        $timestamp = Json::dateTime($data, 'timestamp');

        return $type === self::INBOUND_RECEIVED
            ? new self($type, $timestamp, new WebhookEventData(), InboundReceivedData::fromArray(Json::object($data, 'data')))
            : new self($type, $timestamp, WebhookEventData::fromArray(Json::object($data, 'data')));
    }
}
