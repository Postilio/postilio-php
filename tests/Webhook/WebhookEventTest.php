<?php

declare(strict_types=1);

namespace Postilio\Tests\Webhook;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Postilio\Enum\EmailEventReason;
use Postilio\Enum\EmailStatus;
use Postilio\Tests\Fixtures;
use Postilio\Webhook\InboundAddress;
use Postilio\Webhook\InboundArc;
use Postilio\Webhook\InboundAttachment;
use Postilio\Webhook\InboundAuth;
use Postilio\Webhook\InboundDkim;
use Postilio\Webhook\InboundDmarc;
use Postilio\Webhook\InboundEnvelope;
use Postilio\Webhook\InboundHeader;
use Postilio\Webhook\InboundReceivedData;
use Postilio\Webhook\InboundRelated;
use Postilio\Webhook\InboundSpam;
use Postilio\Webhook\InboundSpf;
use Postilio\Webhook\WebhookEvent;
use Postilio\Webhook\WebhookEventData;

final class WebhookEventTest extends TestCase
{
    #[Test]
    public function parseReadsTheDocsExample(): void
    {
        $at = new \DateTimeImmutable('2026-10-03T14:07:45.102+00:00');

        self::assertEquals(
            new WebhookEvent('email.bounced.v1', $at, new WebhookEventData(
                emailId: '0199a7c4-5a1e-7d2b-9c41-6f3e0b8a2d17',
                projectId: '0199a1b2-0000-7000-8000-000000000001',
                to: 'ada.lovelace@example.com',
                tag: 'sign-in',
                test: false,
                event: EmailStatus::Bounced,
                occurredAt: $at,
                attempt: 1,
                smtpCode: 550,
                enhancedCode: '5.1.1',
                classification: 'InvalidRecipient',
                reason: EmailEventReason::RecipientRejected,
                response: '550 5.1.1 The email account that you tried to reach does not exist',
                remoteHost: 'mx.example.com',
            )),
            WebhookEvent::parse(Fixtures::text('webhook-bounced.json')),
        );
    }

    #[Test]
    public function parseReadsATestEventAndIgnoresFieldsAddedLater(): void
    {
        $event = WebhookEvent::parse('{"type":"webhook.test.v1","timestamp":"2026-10-03T14:07:45+00:00","data":'
            . '{"endpointId":"01a10f00-1111-7222-8333-444455556666","projectId":"0199a1b2-0000-7000-8000-000000000001","test":true,"aFieldAddedLater":1}}');

        self::assertSame('webhook.test.v1', $event->type);
        self::assertSame('01a10f00-1111-7222-8333-444455556666', $event->data->endpointId);
        self::assertTrue($event->data->test);
        self::assertNull($event->data->event);
        self::assertNull($event->data->emailId);
    }

    #[Test]
    public function parseReadsABounceAfterDelivery(): void
    {
        $event = WebhookEvent::parse('{"type":"email.bounced.v1","timestamp":"2026-10-03T14:07:45+00:00","data":'
            . '{"emailId":"0199a7c4-5a1e-7d2b-9c41-6f3e0b8a2d17","test":false,"event":"bounced","reason":"async_bounce","async":true}}');

        self::assertSame(EmailEventReason::AsyncBounce, $event->data->reason);
        self::assertTrue($event->data->async);
        self::assertNull($event->data->remoteHost);
    }

    #[Test]
    public function parseReadsTheSendAtOfAScheduledMessage(): void
    {
        $event = WebhookEvent::parse('{"type":"email.scheduled.v1","timestamp":"2026-10-03T14:07:45+00:00","data":'
            . '{"emailId":"0199a7c4-5a1e-7d2b-9c41-6f3e0b8a2d17","test":false,"event":"scheduled","sendAt":"2026-11-02T09:00:00+01:00"}}');

        self::assertSame(EmailStatus::Scheduled, $event->data->event);
        self::assertEquals(new \DateTimeImmutable('2026-11-02T08:00:00Z'), $event->data->sendAt);
    }

    #[Test]
    public function parseBodyThatIsNotAnEventThrows(): void
    {
        $this->expectException(\UnexpectedValueException::class);

        WebhookEvent::parse('[1, 2]');
    }

    #[Test]
    public function parseReadsTheInboundDocsExample(): void
    {
        $event = WebhookEvent::parse(Fixtures::text('webhook-inbound-received.json'));
        $id = '01a1527c-8e14-7b2a-9c51-3f0e2d6a4b10';

        self::assertEquals(
            new WebhookEvent('inbound.received.v1', new \DateTimeImmutable('2026-10-21T13:52:50.102+00:00'), new WebhookEventData(), new InboundReceivedData(
                inboundId: $id,
                projectId: '0199a1b2-0000-7000-8000-000000000001',
                routeId: '01a15270-3c4d-7e5f-8a6b-7c8d9e0f1a2b',
                test: false,
                receivedAt: new \DateTimeImmutable('2026-10-21T13:52:48.611+00:00'),
                envelope: new InboundEnvelope('marie@example.org', ['support@inbound.northwind-labs.eu'], '209.85.220.41', 'mail-sor-f41.google.com', 'TLSv1.3'),
                from: new InboundAddress('Marie Curie', 'marie@example.org'),
                to: [new InboundAddress('Northwind support', 'support@inbound.northwind-labs.eu')],
                cc: [],
                replyTo: [],
                subject: 'Re: Your order 4821',
                date: new \DateTimeImmutable('2026-10-21T15:52:41+02:00'),
                messageId: '<CAF4x9@mail.gmail.com>',
                inReplyTo: '<01a14f7e2b6d7c119a3e5d0c8e1f4a27@northwind-labs.eu>',
                references: ['<01a14f7e2b6d7c119a3e5d0c8e1f4a27@northwind-labs.eu>'],
                related: new InboundRelated('01a14f7e-2b6d-7c11-9a3e-5d0c8e1f4a27', 'in_reply_to'),
                text: 'Hi, the parcel arrived damaged…',
                textTruncated: false,
                textFromHtml: false,
                html: '<div dir="ltr">Hi, the parcel arrived damaged…</div>',
                htmlTruncated: false,
                headers: [new InboundHeader('Received', 'from mail-sor-f41.google.com …')],
                attachments: [new InboundAttachment(0, 'photo.jpg', 'image/jpeg', 482113, '9f2c…', 'attachment', null, 'none', "https://api.postilio.eu/v1/inbound/messages/{$id}/attachments/0")],
                auth: new InboundAuth(
                    new InboundSpf('pass', 'example.org'),
                    [new InboundDkim('pass', 'example.org', 's1', true)],
                    new InboundDmarc('pass', 'none', true),
                    null,
                ),
                spam: new InboundSpam(1.2, 'clean', ['MIME_GOOD']),
                parseError: null,
                parseWarnings: [],
                contentExpiresAt: new \DateTimeImmutable('2026-10-25T13:52:48.611+00:00'),
            )),
            $event,
        );
    }

    #[Test]
    public function parseOfAnEmailEventHasNoInbound(): void
    {
        self::assertNull(WebhookEvent::parse(Fixtures::text('webhook-bounced.json'))->inbound);
    }

    #[Test]
    public function parseReadsAnArcResultAndAnIntegerScore(): void
    {
        $data = Fixtures::json('webhook-inbound-received.json');
        self::assertIsArray($data['data']);
        $data['data']['auth'] = ['spf' => null, 'dkim' => [], 'dmarc' => null, 'arc' => ['result' => 'fail']];
        $data['data']['spam'] = ['score' => 0, 'verdict' => 'unscored', 'symbols' => []];

        $inbound = WebhookEvent::parse(json_encode($data, \JSON_THROW_ON_ERROR))->inbound;

        self::assertNotNull($inbound);
        self::assertEquals(new InboundAuth(null, [], null, new InboundArc('fail')), $inbound->auth);
        self::assertSame(0.0, $inbound->spam->score);
    }

    #[Test]
    public function parseBodyThatIsNotJsonThrows(): void
    {
        $this->expectException(\UnexpectedValueException::class);

        WebhookEvent::parse('{"type":');
    }
}
