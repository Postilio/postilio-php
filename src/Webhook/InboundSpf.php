<?php

declare(strict_types=1);

namespace Postilio\Webhook;

use Postilio\Internal\Json;

/** The SPF check of a received message. */
final class InboundSpf
{
    public function __construct(
        public readonly string $result,
        /** The domain checked: the envelope sender's; null for a bounce. */
        public readonly ?string $domain,
    ) {}

    /**
     * @param array<mixed> $data
     *
     * @throws \UnexpectedValueException A field is missing or of another type.
     */
    public static function fromArray(array $data): self
    {
        return new self(Json::string($data, 'result'), Json::nullableString($data, 'domain'));
    }
}
