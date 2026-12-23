<?php

declare(strict_types=1);

namespace Postilio\Model;

use Postilio\Enum\InboundRouteAction;
use Postilio\Enum\InboundRouteMatch;
use Postilio\Enum\InboundSpamAction;
use Postilio\Enum\WebhookMode;
use Postilio\Internal\Json;

/** An inbound route: which addresses of a receiving domain take mail, and where it goes. */
final class InboundRouteResponse
{
    /**
     * @param list<string> $senderAllow
     */
    public function __construct(
        /** The route id. */
        public readonly string $id,
        /** The receiving domain whose addresses it takes. */
        public readonly string $domainId,
        /** The name of that domain. */
        public readonly string $domain,
        /** A test route delivers to a test endpoint. */
        public readonly WebhookMode|string $mode,
        /** How it matches an address. */
        public readonly InboundRouteMatch|string $match,
        /** The local part (exact) or its start (prefix), lower case; empty for a catch-all. */
        public readonly string $value,
        /** What happens to its mail. */
        public readonly InboundRouteAction|string $action,
        /** The endpoint of a webhook route; null for a store route, or once the endpoint was deleted. */
        public readonly ?string $endpointId,
        /** What happens to spam. */
        public readonly InboundSpamAction|string $spamAction,
        /** Only mail from these senders (addresses or `@domain`, on the `From` header) is taken; empty takes everyone. */
        public readonly array $senderAllow,
        /** Only mail that passes DMARC is taken. */
        public readonly bool $requireDmarc,
        /** A paused route asks senders to try again later. */
        public readonly bool $paused,
        /** The description, if any. */
        public readonly ?string $description,
        /** When it was added. */
        public readonly \DateTimeImmutable $createdAt,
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
            Json::string($data, 'domainId'),
            Json::string($data, 'domain'),
            Json::enum($data, 'mode', WebhookMode::class),
            Json::enum($data, 'match', InboundRouteMatch::class),
            Json::string($data, 'value'),
            Json::enum($data, 'action', InboundRouteAction::class),
            Json::nullableString($data, 'endpointId'),
            Json::enum($data, 'spamAction', InboundSpamAction::class),
            Json::strings($data, 'senderAllow'),
            Json::bool($data, 'requireDmarc'),
            Json::bool($data, 'paused'),
            Json::nullableString($data, 'description'),
            Json::dateTime($data, 'createdAt'),
        );
    }
}
