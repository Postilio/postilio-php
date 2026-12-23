<?php

declare(strict_types=1);

namespace Postilio\Webhook;

use Postilio\Internal\Json;

/** The DMARC check of a received message's `From` domain. */
final class InboundDmarc
{
    public function __construct(
        /** `pass`, `fail`, `none`, `temperror` or `permerror`. */
        public readonly string $result,
        /** The domain's published policy: `none`, `quarantine` or `reject`; null without one. */
        public readonly ?string $policy,
        /** True when SPF or DKIM passed aligned with `From`. */
        public readonly bool $aligned,
    ) {}

    /**
     * @param array<mixed> $data
     *
     * @throws \UnexpectedValueException A field is missing or of another type.
     */
    public static function fromArray(array $data): self
    {
        return new self(Json::string($data, 'result'), Json::nullableString($data, 'policy'), Json::bool($data, 'aligned'));
    }
}
