<?php

declare(strict_types=1);

namespace Postilio\Enum;

/**
 * The status of a received message. Postilio may add values: a model keeps one it does not know as a string.
 */
enum InboundMessageStatus: string
{
    /** Arrived, not read yet. */
    case Received = 'received';

    /** Its webhook is on its way. */
    case Delivering = 'delivering';

    /** Your endpoint took it. */
    case Delivered = 'delivered';

    /** Your endpoint did not take it within the retries, or its content went first. */
    case Failed = 'failed';

    /** Kept for the API: a store route, or a route without a working endpoint. */
    case Stored = 'stored';

    /** Held back by its route. */
    case Filtered = 'filtered';

    /** Its content went before anything was done with it. */
    case Expired = 'expired';
}
