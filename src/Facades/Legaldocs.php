<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Legaldocs\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Legaldocs\LegaldocsClient.
 *
 * @property-read \HiTechCloud\Legaldocs\Resources\DocumentsResource $documents
 * @property-read \HiTechCloud\Legaldocs\Resources\AcceptancesResource $acceptances
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Legaldocs\LegaldocsClient
 */
final class Legaldocs extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-legaldocs';
    }

    /** The underlying client, for resource access: Legaldocs::client()->documents->... */
    public static function client(): \HiTechCloud\Legaldocs\LegaldocsClient
    {
        /** @var \HiTechCloud\Legaldocs\LegaldocsClient */
        return static::getFacadeRoot();
    }
}
