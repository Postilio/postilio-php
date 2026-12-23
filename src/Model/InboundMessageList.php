<?php

declare(strict_types=1);

namespace Postilio\Model;

use Postilio\Internal\Json;

/** A page of received messages, newest first. */
final class InboundMessageList
{
    /**
     * @param list<InboundMessageResponse> $data
     */
    public function __construct(
        /** The messages. */
        public readonly array $data,
        /** Pass as `before` for the next, older page; null on the last. */
        public readonly ?string $next,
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
            Json::objects($data, 'data', InboundMessageResponse::fromArray(...)),
            Json::nullableString($data, 'next'),
        );
    }
}
