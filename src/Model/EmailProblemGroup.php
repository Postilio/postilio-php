<?php

declare(strict_types=1);

namespace Postilio\Model;

use Postilio\Enum\EmailEventReason;
use Postilio\Enum\EmailStatus;
use Postilio\Internal\Json;

/** The messages with one problem: their status and why, never an address. */
final class EmailProblemGroup
{
    /**
     * @param list<DomainCount> $byDomain
     * @param list<string>      $examples
     */
    public function __construct(
        /** `deferred`, `bounced`, `complained` or `expired`, now. */
        public readonly EmailStatus|string $status,
        /** The stable code of the event that set the status; null when it has none, as a complaint. */
        public readonly EmailEventReason|string|null $reason,
        /** How many messages have this status and reason. */
        public readonly int $messages,
        /** Per sender domain, most messages first. */
        public readonly array $byDomain,
        /** The ids of up to 5 of the newest, to look up with getEmail(). */
        public readonly array $examples,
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
            Json::enum($data, 'status', EmailStatus::class),
            Json::nullableEnum($data, 'reason', EmailEventReason::class),
            Json::int($data, 'messages'),
            Json::objects($data, 'byDomain', DomainCount::fromArray(...)),
            Json::strings($data, 'examples'),
        );
    }
}
