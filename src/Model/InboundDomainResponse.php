<?php

declare(strict_types=1);

namespace Postilio\Model;

use Postilio\Enum\InboundDomainStatus;
use Postilio\Internal\Json;

/** A receiving domain: a name your project takes mail on. */
final class InboundDomainResponse
{
    /**
     * @param list<DnsRecord> $records
     * @param list<string>    $mxFound
     * @param list<string>    $warnings
     */
    public function __construct(
        /** The domain id. */
        public readonly string $id,
        /** The host name. */
        public readonly string $name,
        /** Whether it takes mail. */
        public readonly InboundDomainStatus|string $status,
        /** When its DNS was last checked. */
        public readonly ?\DateTimeImmutable $checkedAt,
        /** The verified sending domain of the project that proves it; null for a domain proven with a TXT token. */
        public readonly ?string $sendingDomain,
        /** What to add at your DNS provider: the TXT token when it needs one, and the MX record. */
        public readonly array $records,
        /** The MX records at the last check, as `10 host`. */
        public readonly array $mxFound,
        /** `mx_shared_priority`, `mx_lower_priority_elsewhere`, `null_mx`, `mx_is_cname` or `name_taken`. */
        public readonly array $warnings,
        /** When it was added. */
        public readonly \DateTimeImmutable $createdAt,
        /** Since when its MX record or proof is missing. */
        public readonly ?\DateTimeImmutable $failingSince,
        /** Since when its mail is refused. */
        public readonly ?\DateTimeImmutable $suspendedSince,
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
            Json::string($data, 'id'),
            Json::string($data, 'name'),
            Json::enum($data, 'status', InboundDomainStatus::class),
            Json::nullableDateTime($data, 'checkedAt'),
            Json::nullableString($data, 'sendingDomain'),
            Json::objects($data, 'records', DnsRecord::fromArray(...)),
            Json::strings($data, 'mxFound'),
            Json::strings($data, 'warnings'),
            Json::dateTime($data, 'createdAt'),
            Json::nullableDateTime($data, 'failingSince'),
            Json::nullableDateTime($data, 'suspendedSince'),
        );
    }
}
