<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Ekyc\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud eKYC API endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['POST', '/sessions', 'sessions->createSession()', ''],
        ['PUT', '/sessions/{id}/images/{kind}', 'sessions->uploadImage()', ''],
        ['POST', '/sessions/{id}/verify', 'sessions->verifySession()', ''],
        ['GET', '/sessions/{id}', 'sessions->getSession()', ''],
        ['DELETE', '/sessions/{id}', 'sessions->deleteSession()', ''],
        ['GET', '/usage', 'usage->getUsage()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:ekyc:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud eKYC API API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudEkyc::client()->...');

        return self::SUCCESS;
    }
}
