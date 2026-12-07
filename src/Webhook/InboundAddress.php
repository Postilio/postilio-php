<?php

declare(strict_types=1);

namespace Postilio\Webhook;

use Postilio\Internal\Json;

/** An address from a header of a received message. */
final class InboundAddress
{
    public function __construct(
        /** The display name; null without one. */
        public readonly ?string $name,
        public readonly string $address,
    ) {}

    /**
     * @param array<mixed> $data
     *
     * @throws \UnexpectedValueException A field is missing or of another type.
     */
    public static function fromArray(array $data): self
    {
        return new self(Json::nullableString($data, 'name'), Json::string($data, 'address'));
    }
}
