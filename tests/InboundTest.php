<?php

declare(strict_types=1);

namespace Postilio\Tests;

use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Postilio\Enum\ErrorCode;
use Postilio\Enum\InboundDomainStatus;
use Postilio\Enum\InboundMessageStatus;
use Postilio\Enum\InboundRouteAction;
use Postilio\Enum\InboundRouteMatch;
use Postilio\Enum\InboundSpamAction;
use Postilio\Enum\WebhookMode;
use Postilio\Exception\PostilioException;
use Postilio\Internal\Json;
use Postilio\Model\CreateInboundDomainRequest;
use Postilio\Model\CreateInboundRouteRequest;
use Postilio\Model\DnsRecord;
use Postilio\Model\InboundDomainList;
use Postilio\Model\InboundDomainResponse;
use Postilio\Model\InboundMessageDetail;
use Postilio\Model\InboundMessageList;
use Postilio\Model\InboundMessageResponse;
use Postilio\Model\InboundRouteList;
use Postilio\Model\InboundRouteResponse;
use Postilio\Model\UpdateInboundRouteRequest;
use Postilio\PostilioClient;
use Postilio\Tests\Http\FakeHttpClient;

/** The inbound API: receiving domains, routes and received messages. */
final class InboundTest extends TestCase
{
    private const ID = '01a1527c-8e14-7b2a-9c51-3f0e2d6a4b10';
    private const OTHER_ID = '01a15270-3c4d-7e5f-8a6b-7c8d9e0f1a2b';

    private FakeHttpClient $http;

    protected function setUp(): void
    {
        $this->http = new FakeHttpClient();
    }

    /** @return iterable<string, array{\Closure(PostilioClient): mixed, string, string, int, string, class-string|null}> */
    public static function operations(): iterable
    {
        $id = self::ID;
        $domain = Fixtures::text('inbound-domain.json');
        $route = Fixtures::text('inbound-route.json');
        $messages = Fixtures::text('inbound-message-list.json');

        yield 'listReceivingDomains' => [static fn(PostilioClient $c) => $c->listReceivingDomains(), 'GET /v1/inbound/domains', '', 200, "{\"data\":[{$domain}]}", InboundDomainList::class];
        yield 'addReceivingDomain' => [static fn(PostilioClient $c) => $c->addReceivingDomain(new CreateInboundDomainRequest('inbound.example.com', confirmExistingMx: true)),
            'POST /v1/inbound/domains', '{"name":"inbound.example.com","confirmExistingMx":true}', 201, $domain, InboundDomainResponse::class];
        yield 'addReceivingDomain, an existing MX not confirmed' => [static fn(PostilioClient $c) => $c->addReceivingDomain(new CreateInboundDomainRequest('inbound.example.com')),
            'POST /v1/inbound/domains', '{"name":"inbound.example.com","confirmExistingMx":false}', 201, $domain, InboundDomainResponse::class];
        yield 'getReceivingDomain' => [static fn(PostilioClient $c) => $c->getReceivingDomain($id), "GET /v1/inbound/domains/{$id}", '', 200, $domain, InboundDomainResponse::class];
        yield 'removeReceivingDomain' => [static fn(PostilioClient $c) => $c->removeReceivingDomain($id), "DELETE /v1/inbound/domains/{$id}", '', 204, '', null];
        yield 'checkReceivingDomain' => [static fn(PostilioClient $c) => $c->checkReceivingDomain($id), "POST /v1/inbound/domains/{$id}/check", '', 200, $domain, InboundDomainResponse::class];
        yield 'listInboundRoutes' => [static fn(PostilioClient $c) => $c->listInboundRoutes(), 'GET /v1/inbound/routes', '', 200, "{\"data\":[{$route}]}", InboundRouteList::class];
        yield 'createInboundRoute, only what is required' => [
            static fn(PostilioClient $c) => $c->createInboundRoute(new CreateInboundRouteRequest($id, InboundRouteMatch::CatchAll, InboundRouteAction::Store)),
            'POST /v1/inbound/routes', "{\"domainId\":\"{$id}\",\"match\":\"catch_all\",\"value\":\"\",\"action\":\"store\",\"requireDmarc\":false}", 201, $route, InboundRouteResponse::class];
        yield 'createInboundRoute, everything' => [
            static fn(PostilioClient $c) => $c->createInboundRoute(new CreateInboundRouteRequest(
                $id,
                InboundRouteMatch::Exact,
                InboundRouteAction::Webhook,
                'support',
                self::OTHER_ID,
                InboundSpamAction::DeliverAll,
                ['@example.org'],
                true,
                WebhookMode::Test,
                'Support mail',
            )),
            'POST /v1/inbound/routes', "{\"domainId\":\"{$id}\",\"match\":\"exact\",\"value\":\"support\",\"action\":\"webhook\",\"endpointId\":\"" . self::OTHER_ID
                . '","spamAction":"deliver_all","senderAllow":["@example.org"],"requireDmarc":true,"mode":"test","description":"Support mail"}', 201, $route, InboundRouteResponse::class];
        yield 'getInboundRoute' => [static fn(PostilioClient $c) => $c->getInboundRoute($id), "GET /v1/inbound/routes/{$id}", '', 200, $route, InboundRouteResponse::class];
        yield 'updateInboundRoute' => [static fn(PostilioClient $c) => $c->updateInboundRoute($id, new UpdateInboundRouteRequest(senderAllow: [], paused: true)),
            "PATCH /v1/inbound/routes/{$id}", '{"senderAllow":[],"paused":true}', 200, $route, InboundRouteResponse::class];
        yield 'updateInboundRoute, the other fields' => [
            static fn(PostilioClient $c) => $c->updateInboundRoute($id, new UpdateInboundRouteRequest(InboundRouteAction::Webhook, self::OTHER_ID, InboundSpamAction::FilterReject, requireDmarc: false, description: 'New')),
            "PATCH /v1/inbound/routes/{$id}", '{"action":"webhook","endpointId":"' . self::OTHER_ID . '","spamAction":"filter_reject","requireDmarc":false,"description":"New"}', 200, $route, InboundRouteResponse::class];
        yield 'deleteInboundRoute' => [static fn(PostilioClient $c) => $c->deleteInboundRoute($id), "DELETE /v1/inbound/routes/{$id}", '', 204, '', null];
        yield 'listInboundMessages' => [static fn(PostilioClient $c) => $c->listInboundMessages(), 'GET /v1/inbound/messages', '', 200, $messages, InboundMessageList::class];
        yield 'listInboundMessages, filtered' => [static fn(PostilioClient $c) => $c->listInboundMessages(InboundMessageStatus::Failed, $id, self::OTHER_ID, 20),
            "GET /v1/inbound/messages?status=failed&route={$id}&before=" . self::OTHER_ID . '&limit=20', '', 200, $messages, InboundMessageList::class];
        yield 'redeliverInboundMessage' => [static fn(PostilioClient $c) => $c->redeliverInboundMessage($id), "POST /v1/inbound/messages/{$id}/redeliver", '', 202, '', null];
        yield 'deleteInboundContent' => [static fn(PostilioClient $c) => $c->deleteInboundContent($id), "DELETE /v1/inbound/messages/{$id}/content", '', 204, '', null];
    }

    /**
     * @param \Closure(PostilioClient): mixed $call
     * @param class-string|null               $answerType
     */
    #[Test]
    #[DataProvider('operations')]
    public function operationSendsItsMethodPathAndBodyAndReadsTheAnswer(\Closure $call, string $request, string $body, int $status, string $answer, ?string $answerType): void
    {
        $this->http->answer($status, $answer);

        $result = $call($this->client());

        self::assertSame($request, $this->http->last()->getMethod() . ' ' . $this->http->last()->getRequestTarget());
        self::assertSame($body, $this->http->bodies[0]);
        self::assertSame('application/json', $this->http->last()->getHeaderLine('Accept'));
        if ($answerType === null) {
            self::assertNull($result);
        } else {
            self::assertInstanceOf($answerType, $result);
        }
    }

    #[Test]
    public function receivingDomainIsReadWithItsRecordsAndWarnings(): void
    {
        $domain = InboundDomainResponse::fromArray(Fixtures::json('inbound-domain.json'));

        self::assertSame(InboundDomainStatus::Pending, $domain->status);
        self::assertSame(['10 mx1.postilio.eu'], array_map(static fn(DnsRecord $r): string => $r->value, $domain->records));
        self::assertSame(['10 mx.example.net'], $domain->mxFound);
        self::assertSame(['mx_shared_priority'], $domain->warnings);
        self::assertNull($domain->sendingDomain);
    }

    #[Test]
    public function inboundRouteIsReadWithItsPatternAndRules(): void
    {
        $route = InboundRouteResponse::fromArray(Fixtures::json('inbound-route.json'));

        self::assertSame(InboundRouteMatch::Exact, $route->match);
        self::assertSame(InboundRouteAction::Webhook, $route->action);
        self::assertSame(InboundSpamAction::FilterReject, $route->spamAction);
        self::assertSame(WebhookMode::Live, $route->mode);
        self::assertSame(['@example.org'], $route->senderAllow);
        self::assertTrue($route->requireDmarc);
        self::assertSame('01a0f3c2-77aa-7c1e-9d2f-0b1c2d3e4f50', $route->endpointId);
    }

    #[Test]
    public function inboundMessageListReadsAPageAndItsCursor(): void
    {
        $page = InboundMessageList::fromArray(Fixtures::json('inbound-message-list.json'));

        self::assertCount(1, $page->data);
        self::assertSame(InboundMessageStatus::Stored, $page->data[0]->status);
        self::assertSame(1.2, $page->data[0]->spamScore);
        self::assertSame(1, $page->data[0]->attachmentCount);
        self::assertSame('pass', $page->data[0]->dmarc);
        self::assertSame(self::OTHER_ID, $page->next);
    }

    #[Test]
    public function inboundMessageNotReadYetHasNoScore(): void
    {
        $message = InboundMessageResponse::fromArray(['status' => 'a_later_status', 'spamScore' => null, 'attachmentCount' => null] + self::message());

        self::assertNull($message->spamScore);
        self::assertNull($message->attachmentCount);
        self::assertSame('a_later_status', $message->status);
    }

    #[Test]
    public function inboundMessageWithAWholeScoreReadsItAsAFloat(): void
    {
        self::assertSame(2.0, InboundMessageResponse::fromArray(['spamScore' => 2] + self::message())->spamScore);
    }

    #[Test]
    public function inboundMessageWithAScoreThatIsNoNumberThrows(): void
    {
        $this->expectExceptionObject(new \UnexpectedValueException('The field spamScore is not a number or null.'));

        InboundMessageResponse::fromArray(['spamScore' => 'high'] + self::message());
    }

    #[Test]
    public function getInboundMessageReadsTheContentAsTheDataOfItsEvent(): void
    {
        $content = Json::object(Fixtures::json('webhook-inbound-received.json'), 'data');
        $this->http->answer(200, json_encode(['content' => $content] + self::message(), \JSON_THROW_ON_ERROR));

        $message = $this->client()->getInboundMessage(self::ID);

        self::assertSame('/v1/inbound/messages/' . self::ID, $this->http->last()->getRequestTarget());
        self::assertSame(self::ID, $message->id);
        self::assertSame(InboundMessageStatus::Stored, $message->status);
        self::assertSame(self::ID, $message->content?->inboundId);
        self::assertSame('Hi, the parcel arrived damaged…', $message->content->text);
        self::assertSame('pass', $message->content->auth->dmarc?->result);
    }

    #[Test]
    public function inboundMessageWhoseContentWentHasNone(): void
    {
        $message = InboundMessageDetail::fromArray(['content' => null, 'contentDeleted' => true] + self::message());

        self::assertTrue($message->contentDeleted);
        self::assertNull($message->content);
    }

    /** @return iterable<string, array{\Closure(PostilioClient): string, string}> */
    public static function downloads(): iterable
    {
        yield 'attachment' => [static fn(PostilioClient $c) => $c->getInboundAttachment(self::ID, 2), '/v1/inbound/messages/' . self::ID . '/attachments/2'];
        yield 'raw message' => [static fn(PostilioClient $c) => $c->getInboundRaw(self::ID), '/v1/inbound/messages/' . self::ID . '/raw'];
    }

    /** @param \Closure(PostilioClient): string $download */
    #[Test]
    #[DataProvider('downloads')]
    public function downloadReturnsTheContentByteForByte(\Closure $download, string $path): void
    {
        $this->http->answer(200, "\xFF\xD8\x00\r\n\x80");

        self::assertSame("\xFF\xD8\x00\r\n\x80", $download($this->client()));
        self::assertSame('GET ' . $path, $this->http->last()->getMethod() . ' ' . $this->http->last()->getRequestTarget());
        self::assertSame('*/*', $this->http->last()->getHeaderLine('Accept'));
    }

    /** @param \Closure(PostilioClient): string $download */
    #[Test]
    #[DataProvider('downloads')]
    public function downloadOfContentThatWentThrowsItsCode(\Closure $download, string $path): void
    {
        $this->http->answer(410, '{"error":"inbound_content_deleted"}');

        try {
            $download($this->client());
            self::fail('No exception.');
        } catch (PostilioException $e) {
            self::assertSame(410, $e->status);
            self::assertSame(ErrorCode::InboundContentDeleted, $e->error());
            self::assertSame("GET {$path} answered 410 (inbound_content_deleted).", $e->getMessage());
        }
    }

    /** @return array<mixed> */
    private static function message(): array
    {
        return Json::objects(Fixtures::json('inbound-message-list.json'), 'data', static fn(array $m): array => $m)[0];
    }

    private function client(): PostilioClient
    {
        $factory = new Psr17Factory();

        return new PostilioClient('pk_test_abcdefghijklmnopqrstuvwxyz012345', $this->http, $factory, $factory);
    }
}
