<?php

declare(strict_types=1);

namespace Postilio\Webhook;

use Postilio\Internal\Json;

/** The email of this project that a received message replies to. */
final class InboundRelated
{
    public function __construct(
        public readonly string $emailId,
        /** Which header named it: `in_reply_to` or `references`. */
        public readonly string $match,
    ) {}

    /**
     * @param array<mixed> $data
     *
     * @throws \UnexpectedValueException A field is missing or of another type.
     */
    public static function fromArray(array $data): self
    {
        return new self(Json::string($data, 'emailId'), Json::string($data, 'match'));
    }
}
