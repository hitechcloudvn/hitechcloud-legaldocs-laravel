<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Legaldocs\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Legaldocs\Facades\Legaldocs;
use HiTechCloud\Laravel\Legaldocs\LegaldocsServiceProvider;
use HiTechCloud\Legaldocs\HttpSender;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected MockSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useSender(new MockSender());
    }

    protected function useSender(MockSender $sender): void
    {
        $this->sender = $sender;
        $this->app->instance(HttpSender::class, $sender);
        $this->app->forgetInstance(\HiTechCloud\Legaldocs\LegaldocsClient::class);
        Legaldocs::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, LegaldocsServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudLegaldocs' => Legaldocs::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-legaldocs.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-legaldocs.key', 'test_key');
    }
}
