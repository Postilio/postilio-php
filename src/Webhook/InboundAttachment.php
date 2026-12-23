<?php

declare(strict_types=1);

namespace Postilio\Webhook;

use Postilio\Internal\Json;

/** The metadata of an attachment of a received message; the content itself is never in the event. */
final class InboundAttachment
{
    public function __construct(
        /** Its place among the message's attachments, from 0. */
        public readonly int $index,
        public readonly ?string $filename,
        /** The MIME type, such as `image/jpeg`. */
        public readonly string $contentType,
        /** The size in bytes. */
        public readonly int $size,
        /** The SHA-256 of the content, in lowercase hex. */
        public readonly string $sha256,
        /** `attachment` or `inline`. */
        public readonly string $disposition,
        /** The `Content-ID` of an inline part; null without one. */
        public readonly ?string $contentId,
        /** `none`, `executable`, `macro` or `archive`, from its name and first bytes; nothing is scanned for viruses. */
        public readonly string $risk,
        /** Where to fetch the content, with an API key. */
        public readonly string $url,
    ) {}

    /**
     * @param array<mixed> $data
     *
     * @throws \UnexpectedValueException A field is missing or of another type.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            Json::int($data, 'index'),
            Json::nullableString($data, 'filename'),
            Json::string($data, 'contentType'),
            Json::int($data, 'size'),
            Json::string($data, 'sha256'),
            Json::string($data, 'disposition'),
            Json::nullableString($data, 'contentId'),
            Json::string($data, 'risk'),
            Json::string($data, 'url'),
        );
    }
}
