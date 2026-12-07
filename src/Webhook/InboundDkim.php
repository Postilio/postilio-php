<?php

declare(strict_types=1);

namespace Postilio\Webhook;

use Postilio\Internal\Json;

/** One DKIM signature of a received message. */
final class InboundDkim
{
    public function __construct(
        public readonly string $result,
        /** The signing domain (`d=`). */
        public readonly ?string $domain,
        /** The selector (`s=`). */
        public readonly ?string $selector,
        /** True when it passed for the `From` domain, or a parent or child of it. */
        public readonly bool $aligned,
    ) {}

    /**
     * @param array<mixed> $data
     *
     * @throws \UnexpectedValueException A field is missing or of another type.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            Json::string($data, 'result'),
            Json::nullableString($data, 'domain'),
            Json::nullableString($data, 'selector'),
            Json::bool($data, 'aligned'),
        );
    }
}
