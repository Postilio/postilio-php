<?php

declare(strict_types=1);

namespace Postilio\Model;

use Postilio\Enum\DnsRecordStatus;
use Postilio\Internal\Json;

/** A DNS record a sending domain needs. */
final class DnsRecord
{
    public function __construct(
        public readonly string $type,
        public readonly string $name,
        public readonly string $value,
        public readonly DnsRecordStatus|string $status,
        /** The value to point the record at instead, while Postilio moves the domain to its new names; null when the record needs nothing. */
        public readonly ?string $newValue = null,
        /** Only next to $newValue, when the record moves to a new name too: the name to create with $newValue. The old record keeps working until the new one is found. */
        public readonly ?string $newName = null,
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
            Json::string($data, 'type'),
            Json::string($data, 'name'),
            Json::string($data, 'value'),
            Json::enum($data, 'status', DnsRecordStatus::class),
            Json::nullableString($data, 'newValue'),
            Json::nullableString($data, 'newName'),
        );
    }
}
