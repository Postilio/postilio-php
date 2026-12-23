<?php

declare(strict_types=1);

namespace Postilio\Webhook;

use Postilio\Internal\Json;

/** A header of a received message, decoded. */
final class InboundHeader
{
    public function __construct(
        public readonly string $name,
        public readonly string $value,
    ) {}

    /**
     * @param array<mixed> $data
     *
     * @throws \UnexpectedValueException A field is missing or of another type.
     */
    public static function fromArray(array $data): self
    {
        return new self(Json::string($data, 'name'), Json::string($data, 'value'));
    }
}
