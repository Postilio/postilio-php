<?php

declare(strict_types=1);

namespace Postilio\Model;

use Postilio\Enum\InboundRouteAction;
use Postilio\Enum\InboundRouteMatch;
use Postilio\Enum\InboundSpamAction;
use Postilio\Enum\WebhookMode;
use Postilio\Internal\Json;

/** An inbound route to add. */
final class CreateInboundRouteRequest
{
    /**
     * @param list<string>|null $senderAllow Take mail only from these senders: addresses or `@domain`, at most 100; empty or
     *                                       null takes everyone.
     */
    public function __construct(
        /** A receiving domain of the project. */
        public readonly string $domainId,
        public readonly InboundRouteMatch|string $match,
        public readonly InboundRouteAction|string $action,
        /** The local part (exact) or its start (prefix), at most 64 characters; leave it empty for a catch-all. */
        public readonly string $value = '',
        /** For a webhook route: an endpoint of the project in the route's mode. The route turns its `inbound` event on. */
        public readonly ?string $endpointId = null,
        /** `filter_reject` by default. */
        public readonly InboundSpamAction|string|null $spamAction = null,
        public readonly ?array $senderAllow = null,
        /** Take only mail that passes DMARC. */
        public readonly bool $requireDmarc = false,
        /** `live` (the default) or `test`. */
        public readonly WebhookMode|string|null $mode = null,
        /** At most 200 characters. */
        public readonly ?string $description = null,
    ) {}

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return Json::fields([
            'domainId' => $this->domainId,
            'match' => $this->match,
            'value' => $this->value,
            'action' => $this->action,
            'endpointId' => $this->endpointId,
            'spamAction' => $this->spamAction,
            'senderAllow' => $this->senderAllow,
            'requireDmarc' => $this->requireDmarc,
            'mode' => $this->mode,
            'description' => $this->description,
        ]);
    }
}
