<?php

declare(strict_types=1);

namespace Postilio\Webhook;

use Postilio\Internal\Json;

/** The SMTP envelope of a received message. */
final class InboundEnvelope
{
    /** @param list<string> $recipients */
    public function __construct(
        /** The envelope sender (MAIL FROM); empty for a bounce. */
        public readonly string $mailFrom,
        /** The envelope recipients (RCPT TO). */
        public readonly array $recipients,
        /** The sending server's address. */
        public readonly ?string $remoteIp,
        /** The name the sending server gave in HELO or EHLO. */
        public readonly ?string $helo,
        /** The session's TLS version, such as `TLSv1.3`; null without STARTTLS. */
        public readonly ?string $tls,
    ) {}

    /**
     * @param array<mixed> $data
     *
     * @throws \UnexpectedValueException A field is missing or of another type.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            Json::string($data, 'mailFrom'),
            Json::strings($data, 'recipients'),
            Json::nullableString($data, 'remoteIp'),
            Json::nullableString($data, 'helo'),
            Json::nullableString($data, 'tls'),
        );
    }
}
