<?php

declare(strict_types=1);

namespace Postilio\Enum;

/**
 * How an inbound route matches an address. An exact route wins over a prefix, the longest prefix over a shorter one, a prefix over the catch-all.
 * Postilio may add values: a model keeps one it does not know as a string.
 */
enum InboundRouteMatch: string
{
    /** The local part is the value. */
    case Exact = 'exact';

    /** The local part starts with the value. */
    case Prefix = 'prefix';

    /** Every other address of the domain. */
    case CatchAll = 'catch_all';
}
