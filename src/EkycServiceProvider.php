<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Ekyc;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Ekyc\EkycClient;
use HiTechCloud\Ekyc\HttpSender;

/** Registers the HiTechCloud eKYC API client, facade alias, commands. */
final class EkycServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-ekyc';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-ekyc.php';
    }

    protected function clientClass(): string
    {
        return EkycClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/ekyc-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new EkycClient($options);
    }
}
