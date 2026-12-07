<?php

declare(strict_types=1);

namespace Postilio\Enum;

/**
 * The status of a sending domain. Postilio may add values: a model keeps one it does not know as a string.
 */
enum DomainStatus: string
{
    /** Not all records found yet; nothing can be sent from it. */
    case Pending = 'pending';

    /**
     * Everything needed to send is found, so it sends as verified; the DKIM record of its second selector is missing,
     * and without it Postilio cannot replace the key later without your help.
     */
    case PartiallyVerified = 'partially_verified';
    /** All records found. */
    case Verified = 'verified';

    /** A record went missing; it keeps sending for 72 hours after `failingSince`. */
    case Failing = 'failing';
}
