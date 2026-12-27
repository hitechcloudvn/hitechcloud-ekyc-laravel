<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Ekyc\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Ekyc\Facades\Ekyc;
use HiTechCloud\Laravel\Ekyc\EkycServiceProvider;
use HiTechCloud\Ekyc\HttpSender;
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
        $this->app->forgetInstance(\HiTechCloud\Ekyc\EkycClient::class);
        Ekyc::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, EkycServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudEkyc' => Ekyc::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-ekyc.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-ekyc.key', 'test_key');
        $app['config']->set('hitechcloud-ekyc.secret', 'test_secret');
    }
}
