<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Legaldocs;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Legaldocs\LegaldocsClient;
use HiTechCloud\Legaldocs\HttpSender;

/** Registers the HiTechCloud Legal Docs client, facade alias, commands. */
final class LegaldocsServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-legaldocs';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-legaldocs.php';
    }

    protected function clientClass(): string
    {
        return LegaldocsClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/legaldocs-laravel';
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

        return new LegaldocsClient($options);
    }
}
