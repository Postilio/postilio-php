<?php

declare(strict_types=1);

namespace Postilio\Enum;

/**
 * The status of a receiving domain. Postilio may add values: a model keeps one it does not know as a string.
 */
enum InboundDomainStatus: string
{
    /** Waiting for its proof or its MX record. */
    case Pending = 'pending';

    /** Takes mail. */
    case Active = 'active';

    /** Its MX record or proof went missing; it still takes mail for a while. */
    case Failing = 'failing';

    /** Its proof was gone too long; mail is refused. */
    case Suspended = 'suspended';
}
