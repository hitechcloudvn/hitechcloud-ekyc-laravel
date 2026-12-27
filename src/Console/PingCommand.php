<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Ekyc\Console;

use Illuminate\Console\Command;
use HiTechCloud\Ekyc\EkycClient;
use HiTechCloud\Ekyc\Exception\ApiError;

/** Checks connectivity and credentials by calling getUsage (GET /usage). */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:ekyc:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud eKYC API';

    public function handle(EkycClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        try {
            $result = $client->usage->getUsage();
        } catch (ApiError $error) {
            $this->error(sprintf('HTTP %d %s: %s', $error->status, $error->errorCode ?? '', $error->getMessage()));

            return self::FAILURE;
        }
        $this->info('OK: GET /usage');
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
