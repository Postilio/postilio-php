<?php

declare(strict_types=1);

namespace Postilio\Webhook;

use Postilio\Internal\Json;

/** What Postilio's SPF, DKIM, DMARC and ARC checks of a received message found. */
final class InboundAuth
{
    /** @param list<InboundDkim> $dkim */
    public function __construct(
        /** SPF of the envelope sender. */
        public readonly ?InboundSpf $spf,
        /** Every DKIM signature. */
        public readonly array $dkim,
        /** DMARC of the `From` domain: trust the `From` header only when it is `pass`. */
        public readonly ?InboundDmarc $dmarc,
        /** ARC, when the message has a seal; a `pass` does not turn a DMARC `fail` into a pass. */
        public readonly ?InboundArc $arc,
    ) {}

    /**
     * @param array<mixed> $data
     *
     * @throws \UnexpectedValueException A field is missing or of another type.
     */
    public static function fromArray(array $data): self
    {
        $spf = Json::nullableObject($data, 'spf');
        $dmarc = Json::nullableObject($data, 'dmarc');
        $arc = Json::nullableObject($data, 'arc');

        return new self(
            $spf === null ? null : InboundSpf::fromArray($spf),
            Json::objects($data, 'dkim', InboundDkim::fromArray(...)),
            $dmarc === null ? null : InboundDmarc::fromArray($dmarc),
            $arc === null ? null : InboundArc::fromArray($arc),
        );
    }
}
