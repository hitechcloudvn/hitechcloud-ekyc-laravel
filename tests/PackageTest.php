<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Ekyc\Tests;

use HiTechCloud\Laravel\Ekyc\Console\EndpointsCommand;
use HiTechCloud\Laravel\Ekyc\Facades\Ekyc;
use HiTechCloud\Ekyc\EkycClient;
use HiTechCloud\Ekyc\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(EkycClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-ekyc'));
        self::assertSame($client, Ekyc::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        Ekyc::client()->usage->getUsage();
        self::assertSame('/v1/usage', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertSame('test_key', $this->sender->calls[0]['headers']['X-HiTechCloud-Key-Id']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        Ekyc::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(6, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:ekyc:endpoints')
            ->expectsOutputToContain('/sessions')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:ekyc:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:ekyc:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/ekyc-laravel')->assertExitCode(0);
    }
}
