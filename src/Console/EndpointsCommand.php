<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Legaldocs\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Legal Docs endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/documents', 'documents->listDocuments()', ''],
        ['POST', '/acceptances', 'acceptances->recordAcceptance()', ''],
        ['GET', '/subjects', 'acceptances->getSubjectStatus()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:legaldocs:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Legal Docs API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudLegaldocs::client()->...');

        return self::SUCCESS;
    }
}
