<?php

declare(strict_types=1);

namespace Postilio\Webhook;

use Postilio\Internal\Json;

/** The spam score of a received message. */
final class InboundSpam
{
    /** @param list<string> $symbols */
    public function __construct(
        /** rspamd's score. */
        public readonly float $score,
        /** `clean`, `suspect`, `spam`, or `unscored` when the check did not answer. */
        public readonly string $verdict,
        /** Up to ten of the rules that weighed most. */
        public readonly array $symbols,
    ) {}

    /**
     * @param array<mixed> $data
     *
     * @throws \UnexpectedValueException A field is missing or of another type.
     */
    public static function fromArray(array $data): self
    {
        return new self(Json::float($data, 'score'), Json::string($data, 'verdict'), Json::strings($data, 'symbols'));
    }
}
