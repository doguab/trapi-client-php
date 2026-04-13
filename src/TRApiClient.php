<?php

declare(strict_types=1);

namespace TRApi;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class TRApiClient
{
    private Client $http;
    private array $headers;

    public function __construct(
        ?string $rapidApiKey = null,
        ?string $rapidApiHost = null,
        ?string $proxySecret = null,
        ?string $baseUrl = null,
        float $timeout = 30.0,
    ) {
        if ($rapidApiKey && $rapidApiHost) {
            $base = $baseUrl ?? "https://{$rapidApiHost}";
            $this->headers = [
                'X-RapidAPI-Key' => $rapidApiKey,
                'X-RapidAPI-Host' => $rapidApiHost,
                'Content-Type' => 'application/json',
            ];
        } elseif ($proxySecret) {
            $base = $baseUrl ?? 'https://trapi.tr';
            $this->headers = [
                'X-RapidAPI-Proxy-Secret' => $proxySecret,
                'Content-Type' => 'application/json',
            ];
        } else {
            throw new \InvalidArgumentException(
                'Provide either (rapidApiKey + rapidApiHost) or proxySecret.'
            );
        }

        $this->http = new Client([
            'base_uri' => rtrim($base, '/'),
            'timeout' => $timeout,
            'headers' => $this->headers,
        ]);
    }

    /**
     * @throws GuzzleException
     */
    private function get(string $path, array $query = []): array
    {
        $query = array_filter($query, fn ($v) => $v !== null);
        $response = $this->http->get($path, $query ? ['query' => $query] : []);

        return json_decode($response->getBody()->getContents(), true);
    }

    // ── Phone ──

    public function phoneValidate(string $number, string $lang = 'tr'): array
    {
        return $this->get('/v1/phone/validate', compact('number', 'lang'));
    }

    public function phoneOperator(string $number, string $lang = 'tr'): array
    {
        return $this->get('/v1/phone/operator', compact('number', 'lang'));
    }

    public function phoneFormat(string $number, string $style = 'international', string $lang = 'tr'): array
    {
        return $this->get('/v1/phone/format', compact('number', 'style', 'lang'));
    }

    public function phoneCity(string $number, string $lang = 'tr'): array
    {
        return $this->get('/v1/phone/city', compact('number', 'lang'));
    }

    // ── Market ──

    public function marketExchangeRates(string $lang = 'tr'): array
    {
        return $this->get('/v1/market/exchange-rates', compact('lang'));
    }

    public function marketExchangeRate(string $currency, string $lang = 'tr'): array
    {
        return $this->get("/v1/market/exchange-rate/{$currency}", compact('lang'));
    }

    public function marketGoldPrices(string $lang = 'tr'): array
    {
        return $this->get('/v1/market/gold-prices', compact('lang'));
    }

    public function marketConvert(float $amount, string $source = 'USD', string $target = 'TRY', string $lang = 'tr'): array
    {
        return $this->get('/v1/market/convert', compact('amount', 'source', 'target', 'lang'));
    }

    // ── Finance (validators) ──

    public function financeValidateIban(string $iban, string $lang = 'tr'): array
    {
        return $this->get('/v1/finance/iban/validate', compact('iban', 'lang'));
    }

    public function financeLookupBin(string $binNumber, string $lang = 'tr'): array
    {
        return $this->get('/v1/finance/bin/lookup', ['bin_number' => $binNumber, 'lang' => $lang]);
    }

    public function financeValidateTckn(string $tckn, string $lang = 'tr'): array
    {
        return $this->get('/v1/finance/tckn/validate', compact('tckn', 'lang'));
    }

    public function financeValidateVkn(string $vkn, string $lang = 'tr'): array
    {
        return $this->get('/v1/finance/vkn/validate', compact('vkn', 'lang'));
    }

    // ── Company ──

    public function companyVknLookup(string $vkn, string $lang = 'tr'): array
    {
        return $this->get('/v1/company/vkn-lookup', compact('vkn', 'lang'));
    }

    public function companyTaxOffices(?string $city = null, string $lang = 'tr'): array
    {
        return $this->get('/v1/company/tax-offices', array_filter(compact('city', 'lang')));
    }

    // ── Calendar ──

    public function calendarHolidays(int $year, string $lang = 'tr'): array
    {
        return $this->get("/v1/calendar/holidays/{$year}", compact('lang'));
    }

    public function calendarIsBusinessDay(string $date, string $lang = 'tr'): array
    {
        return $this->get('/v1/calendar/is-business-day', compact('date', 'lang'));
    }

    public function calendarBusinessDays(string $start, string $end, string $lang = 'tr'): array
    {
        return $this->get('/v1/calendar/business-days', compact('start', 'end', 'lang'));
    }

    public function calendarNextBusinessDay(string $date, int $n = 1, string $lang = 'tr'): array
    {
        return $this->get('/v1/calendar/next-business-day', compact('date', 'n', 'lang'));
    }

    public function calendarBistTradingDays(int $year, string $lang = 'tr'): array
    {
        return $this->get("/v1/calendar/bist-trading-days/{$year}", compact('lang'));
    }

    // ── Islamic ──

    public function islamicPrayerTimes(string $city, ?string $date = null, ?string $district = null, string $lang = 'tr'): array
    {
        return $this->get('/v1/islamic/prayer-times', compact('city', 'date', 'district', 'lang'));
    }

    public function islamicLocationsCities(string $lang = 'tr'): array
    {
        return $this->get('/v1/islamic/locations/cities', compact('lang'));
    }

    public function islamicHijriToday(string $lang = 'tr'): array
    {
        return $this->get('/v1/islamic/hijri/today', compact('lang'));
    }

    public function islamicQuranRandom(string $lang = 'tr'): array
    {
        return $this->get('/v1/islamic/quran/random', compact('lang'));
    }
}
