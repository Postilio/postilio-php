<?php

declare(strict_types=1);

namespace Postilio\Enum;

/**
 * What an inbound route does with spam. Postilio may add values: a model keeps one it does not know as a string.
 */
enum InboundSpamAction: string
{
    /** Hold back what the spam filter would reject (the default). */
    case FilterReject = 'filter_reject';

    /** Deliver everything. */
    case DeliverAll = 'deliver_all';
}
