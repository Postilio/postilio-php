<?php

declare(strict_types=1);

namespace Postilio\Model;

use Postilio\Internal\Json;

/** A receiving domain to add. */
final class CreateInboundDomainRequest
{
    public function __construct(
        /** A host name of at least two labels; a subdomain that receives no mail today is best. */
        public readonly string $name,
        /** Go ahead although the name has MX records of another party: mail to it stops arriving there once its MX points at Postilio. */
        public readonly bool $confirmExistingMx = false,
    ) {}

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return Json::fields(['name' => $this->name, 'confirmExistingMx' => $this->confirmExistingMx]);
    }
}
