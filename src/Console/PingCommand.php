<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Legaldocs\Console;

use Illuminate\Console\Command;
use HiTechCloud\Legaldocs\LegaldocsClient;
use HiTechCloud\Legaldocs\Exception\ApiError;

/** Checks connectivity and credentials by calling listDocuments (GET /documents). */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:legaldocs:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud Legal Docs';

    public function handle(LegaldocsClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        try {
            $result = $client->documents->listDocuments();
        } catch (ApiError $error) {
            $this->error(sprintf('HTTP %d %s: %s', $error->status, $error->errorCode ?? '', $error->getMessage()));

            return self::FAILURE;
        }
        $this->info('OK: GET /documents');
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
