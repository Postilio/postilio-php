<?php

declare(strict_types=1);

namespace Postilio\Webhook;

use Postilio\Internal\Json;

/**
 * The data of an `inbound.received.v1` event: a received message with its envelope, authentication and spam score.
 * Every field is always present, also when empty. The content is untrusted input: check $auth before you trust $from,
 * and never show $html without sanitizing it.
 */
final class InboundReceivedData
{
    /**
     * @param list<InboundAddress>    $to
     * @param list<InboundAddress>    $cc
     * @param list<InboundAddress>    $replyTo
     * @param list<string>            $references
     * @param list<InboundHeader>     $headers
     * @param list<InboundAttachment> $attachments
     * @param list<string>            $parseWarnings
     */
    public function __construct(
        /** The received message; also the `webhook-id` of every attempt. */
        public readonly string $inboundId,
        public readonly string $projectId,
        /** The inbound route that took it. */
        public readonly ?string $routeId,
        /** True when a test route took it. */
        public readonly bool $test,
        public readonly \DateTimeImmutable $receivedAt,
        public readonly InboundEnvelope $envelope,
        /** The `From` header; trust it only when $auth->dmarc passed. */
        public readonly ?InboundAddress $from,
        public readonly array $to,
        public readonly array $cc,
        public readonly array $replyTo,
        public readonly ?string $subject,
        /** The `Date` header. */
        public readonly ?\DateTimeImmutable $date,
        public readonly ?string $messageId,
        public readonly ?string $inReplyTo,
        public readonly array $references,
        /** The email of this project it replies to; a hint, since headers can be made up. */
        public readonly ?InboundRelated $related,
        /** The plain text, cut at 256 KiB. */
        public readonly ?string $text,
        public readonly bool $textTruncated,
        /** True when $text was taken from the html, because there was no plain part. */
        public readonly bool $textFromHtml,
        /** The html, cut at 256 KiB. Untrusted: sanitize it before you show it. */
        public readonly ?string $html,
        public readonly bool $htmlTruncated,
        /** Every header in order, decoded. */
        public readonly array $headers,
        /** The attachments' metadata; fetch the content through their url. */
        public readonly array $attachments,
        public readonly InboundAuth $auth,
        public readonly InboundSpam $spam,
        /** Why the message could not be read within the limits, such as `too_many_parts`; null when it could. */
        public readonly ?string $parseError,
        /** Warnings from reading it, such as `charset_unknown`. */
        public readonly array $parseWarnings,
        /** Until when the content can be fetched through the API. */
        public readonly \DateTimeImmutable $contentExpiresAt,
    ) {}

    /**
     * @param array<mixed> $data
     *
     * @throws \UnexpectedValueException A field is missing or of another type.
     */
    public static function fromArray(array $data): self
    {
        $related = Json::nullableObject($data, 'related');
        $from = Json::nullableObject($data, 'from');

        return new self(
            Json::string($data, 'inboundId'),
            Json::string($data, 'projectId'),
            Json::nullableString($data, 'routeId'),
            Json::bool($data, 'test'),
            Json::dateTime($data, 'receivedAt'),
            InboundEnvelope::fromArray(Json::object($data, 'envelope')),
            $from === null ? null : InboundAddress::fromArray($from),
            Json::objects($data, 'to', InboundAddress::fromArray(...)),
            Json::objects($data, 'cc', InboundAddress::fromArray(...)),
            Json::objects($data, 'replyTo', InboundAddress::fromArray(...)),
            Json::nullableString($data, 'subject'),
            Json::nullableDateTime($data, 'date'),
            Json::nullableString($data, 'messageId'),
            Json::nullableString($data, 'inReplyTo'),
            Json::strings($data, 'references'),
            $related === null ? null : InboundRelated::fromArray($related),
            Json::nullableString($data, 'text'),
            Json::bool($data, 'textTruncated'),
            Json::bool($data, 'textFromHtml'),
            Json::nullableString($data, 'html'),
            Json::bool($data, 'htmlTruncated'),
            Json::objects($data, 'headers', InboundHeader::fromArray(...)),
            Json::objects($data, 'attachments', InboundAttachment::fromArray(...)),
            InboundAuth::fromArray(Json::object($data, 'auth')),
            InboundSpam::fromArray(Json::object($data, 'spam')),
            Json::nullableString($data, 'parseError'),
            Json::strings($data, 'parseWarnings'),
            Json::dateTime($data, 'contentExpiresAt'),
        );
    }
}
