<?php

declare(strict_types=1);

namespace TRApi\Facades;

use Illuminate\Support\Facades\Facade;
use TRApi\TRApiClient;

/**
 * @method static array phoneValidate(string $number, string $lang = 'tr')
 * @method static array phoneOperator(string $number, string $lang = 'tr')
 * @method static array marketExchangeRates(string $lang = 'tr')
 * @method static array marketGoldPrices(string $lang = 'tr')
 * @method static array marketConvert(float $amount, string $source = 'USD', string $target = 'TRY', string $lang = 'tr')
 * @method static array financeValidateIban(string $iban, string $lang = 'tr')
 * @method static array financeValidateTckn(string $tckn, string $lang = 'tr')
 * @method static array companyVknLookup(string $vkn, string $lang = 'tr')
 * @method static array calendarHolidays(int $year, string $lang = 'tr')
 * @method static array calendarIsBusinessDay(string $date, string $lang = 'tr')
 * @method static array islamicPrayerTimes(string $city, ?string $date = null, ?string $district = null, string $lang = 'tr')
 *
 * @see TRApiClient
 */
class TRApi extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TRApiClient::class;
    }
}
