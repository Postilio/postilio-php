<?php

declare(strict_types=1);

namespace Postilio\Webhook;

use Postilio\Internal\Json;

/** The ARC check of a received message that has a seal. */
final class InboundArc
{
    public function __construct(
        /** `pass`, `fail`, `temperror` or `permerror`. */
        public readonly string $result,
    ) {}

    /**
     * @param array<mixed> $data
     *
     * @throws \UnexpectedValueException A field is missing or of another type.
     */
    public static function fromArray(array $data): self
    {
        return new self(Json::string($data, 'result'));
    }
}
