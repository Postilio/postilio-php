<?php

declare(strict_types=1);

namespace Postilio\Model;

use Postilio\Enum\InboundRouteAction;
use Postilio\Enum\InboundSpamAction;
use Postilio\Internal\Json;

/** Changes to an inbound route: what is left null stays as it is. Its domain, match, value and mode never change. */
final class UpdateInboundRouteRequest
{
    /**
     * @param list<string>|null $senderAllow The new list of senders; an empty one takes everyone.
     */
    public function __construct(
        /** `store` clears the endpoint. */
        public readonly InboundRouteAction|string|null $action = null,
        /** The endpoint of a webhook route. */
        public readonly ?string $endpointId = null,
        public readonly InboundSpamAction|string|null $spamAction = null,
        public readonly ?array $senderAllow = null,
        /** Take only mail that passes DMARC. */
        public readonly ?bool $requireDmarc = null,
        /** True pauses the route (senders are asked to try again later), false resumes it. */
        public readonly ?bool $paused = null,
        public readonly ?string $description = null,
    ) {}

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return Json::fields([
            'action' => $this->action,
            'endpointId' => $this->endpointId,
            'spamAction' => $this->spamAction,
            'senderAllow' => $this->senderAllow,
            'requireDmarc' => $this->requireDmarc,
            'paused' => $this->paused,
            'description' => $this->description,
        ]);
    }
}
