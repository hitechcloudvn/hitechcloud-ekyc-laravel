<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Ekyc\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Ekyc\EkycClient.
 *
 * @property-read \HiTechCloud\Ekyc\Resources\SessionsResource $sessions
 * @property-read \HiTechCloud\Ekyc\Resources\UsageResource $usage
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Ekyc\EkycClient
 */
final class Ekyc extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-ekyc';
    }

    /** The underlying client, for resource access: Ekyc::client()->sessions->... */
    public static function client(): \HiTechCloud\Ekyc\EkycClient
    {
        /** @var \HiTechCloud\Ekyc\EkycClient */
        return static::getFacadeRoot();
    }
}
