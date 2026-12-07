<?php

declare(strict_types=1);

namespace Postilio\Model;

use Postilio\Internal\Json;

/** The messages of a period that are deferred, bounced, complained or expired now, counted per status and reason. */
final class EmailProblems
{
    /** @param list<EmailProblemGroup> $data */
    public function __construct(
        /** `24h` or `7d`. */
        public readonly string $period,
        /** The start of the period: the first hour (24h) or day (7d) counted, UTC. */
        public readonly \DateTimeImmutable $from,
        /** Now: the end of the period. */
        public readonly \DateTimeImmutable $to,
        /** The sender domain these are of; null for every domain. */
        public readonly ?string $domain,
        /** Most messages first. */
        public readonly array $data,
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
            Json::string($data, 'period'),
            Json::dateTime($data, 'from'),
            Json::dateTime($data, 'to'),
            Json::nullableString($data, 'domain'),
            Json::objects($data, 'data', EmailProblemGroup::fromArray(...)),
        );
    }
}
