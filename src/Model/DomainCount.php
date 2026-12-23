<?php

declare(strict_types=1);

namespace Postilio\Model;

use Postilio\Internal\Json;

/** Messages of one sender domain. */
final class DomainCount
{
    public function __construct(
        public readonly string $domain,
        public readonly int $messages,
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
        return new self(Json::string($data, 'domain'), Json::int($data, 'messages'));
    }
}
