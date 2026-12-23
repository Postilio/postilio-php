<?php

declare(strict_types=1);

namespace Postilio\Enum;

/**
 * What an inbound route does with a message. Postilio may add values: a model keeps one it does not know as a string.
 */
enum InboundRouteAction: string
{
    /** Deliver it to a webhook endpoint. */
    case Webhook = 'webhook';

    /** Keep it for the API only, until its content goes. */
    case Store = 'store';
}
