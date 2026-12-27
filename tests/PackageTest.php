<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Legaldocs\Tests;

use HiTechCloud\Laravel\Legaldocs\Console\EndpointsCommand;
use HiTechCloud\Laravel\Legaldocs\Facades\Legaldocs;
use HiTechCloud\Legaldocs\LegaldocsClient;
use HiTechCloud\Legaldocs\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(LegaldocsClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-legaldocs'));
        self::assertSame($client, Legaldocs::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        Legaldocs::client()->documents->listDocuments();
        self::assertSame('/v1/documents', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertSame('Bearer test_key', $this->sender->calls[0]['headers']['Authorization']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        Legaldocs::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(3, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:legaldocs:endpoints')
            ->expectsOutputToContain('/documents')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:legaldocs:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:legaldocs:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/legaldocs-laravel')->assertExitCode(0);
    }
}
