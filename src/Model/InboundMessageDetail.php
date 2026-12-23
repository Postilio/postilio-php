<?php

declare(strict_types=1);

namespace Postilio\Model;

use Postilio\Enum\InboundMessageStatus;
use Postilio\Internal\Json;
use Postilio\Webhook\InboundReceivedData;

/** A received message with its content while that is kept. */
final class InboundMessageDetail
{
    /**
     * @param list<string> $recipients
     */
    public function __construct(
        /** The message id; the same as its event's `inboundId`. */
        public readonly string $id,
        /** The route it came in by; null once that route was deleted. */
        public readonly ?string $routeId,
        /** The receiving domain it was addressed to. */
        public readonly string $domainId,
        /** True when a test route took it. */
        public readonly bool $test,
        /** When it arrived. */
        public readonly \DateTimeImmutable $receivedAt,
        /** Where it stands. */
        public readonly InboundMessageStatus|string $status,
        /** Why it was held back (`filtered`): `sender_not_allowed`, `dmarc_failed` or `spam`. */
        public readonly ?string $filteredReason,
        /** Why it expired: `content_expired` or `lost_in_restore`. */
        public readonly ?string $expiredReason,
        /** The envelope sender, lower case; empty for a bounce. */
        public readonly string $mailFrom,
        /** The envelope recipients on this receiving domain. */
        public readonly array $recipients,
        /** The address of the `From` header; trust it only when `dmarc` is `pass`. */
        public readonly ?string $from,
        /** Only when the project keeps subjects. */
        public readonly ?string $subject,
        /** The `Message-ID` header. */
        public readonly ?string $messageId,
        /** The `In-Reply-To` header. */
        public readonly ?string $inReplyTo,
        /** The email this project sent that it replies to. */
        public readonly ?string $relatedEmailId,
        /** The size of the raw message. */
        public readonly int $sizeBytes,
        /** How many attachments it has; null when it was not read. */
        public readonly ?int $attachmentCount,
        /** The spam score; null without one. */
        public readonly ?float $spamScore,
        /** `clean`, `suspect`, `spam` or `unscored`. */
        public readonly ?string $spamVerdict,
        /** The DMARC result of the `From` domain: `pass`, `fail`, `none` and so on. */
        public readonly ?string $dmarc,
        /** Why it could not be read within the limits, as in the event. */
        public readonly ?string $parseError,
        /** When your endpoint took it. */
        public readonly ?\DateTimeImmutable $deliveredAt,
        /** When its content goes at the latest. */
        public readonly \DateTimeImmutable $contentExpiresAt,
        /** True once its content went: only this metadata is left. */
        public readonly bool $contentDeleted,
        /** The data of its `inbound.received.v1` event; null once the content went. Untrusted input, as in the event. */
        public readonly ?InboundReceivedData $content,
    ) {}

    /**
     * Reads the model from a decoded JSON answer.
     *
     * @param array<mixed> $data
     *
     * @throws \UnexpectedValueException A field is missing or of another type.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            Json::string($data, 'id'),
            Json::nullableString($data, 'routeId'),
            Json::string($data, 'domainId'),
            Json::bool($data, 'test'),
            Json::dateTime($data, 'receivedAt'),
            Json::enum($data, 'status', InboundMessageStatus::class),
            Json::nullableString($data, 'filteredReason'),
            Json::nullableString($data, 'expiredReason'),
            Json::string($data, 'mailFrom'),
            Json::strings($data, 'recipients'),
            Json::nullableString($data, 'from'),
            Json::nullableString($data, 'subject'),
            Json::nullableString($data, 'messageId'),
            Json::nullableString($data, 'inReplyTo'),
            Json::nullableString($data, 'relatedEmailId'),
            Json::int($data, 'sizeBytes'),
            Json::nullableInt($data, 'attachmentCount'),
            Json::nullableFloat($data, 'spamScore'),
            Json::nullableString($data, 'spamVerdict'),
            Json::nullableString($data, 'dmarc'),
            Json::nullableString($data, 'parseError'),
            Json::nullableDateTime($data, 'deliveredAt'),
            Json::dateTime($data, 'contentExpiresAt'),
            Json::bool($data, 'contentDeleted'),
            ($v = Json::nullableObject($data, 'content')) === null ? null : InboundReceivedData::fromArray($v),
        );
    }
}
