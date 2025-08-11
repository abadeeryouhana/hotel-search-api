<?php
namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Promise;
use Illuminate\Support\Facades\Log;

class SupplierIntegrationService
{
    protected $client;

  protected $suppliers = [
        'supplier_a' ,
        'supplier_b' ,
        'supplier_c',
        'supplier_d',
    ];


    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function fetchFromAllSuppliers(array $params)
    {
        $promises = [];

        foreach ($this->suppliers as $supplier) {
            // dd($supplier);
            $promises[$supplier] = $this->client->getAsync(
                $this->getSupplierUrl($supplier),
                ['query' => $this->prepareSupplierParams($supplier, $params)]
            );
        }

        try {
            $responses = Promise\Utils::settle($promises)->wait();
            return $this->processResponses($responses);
        } catch (\Exception $e) {
            Log::error('Supplier requests failed: ' . $e->getMessage());
            return [];
        }
    }

    protected function getSupplierUrl(string $supplier): string
    {
        $url = config("suppliers.{$supplier}.url") ??
            env(strtoupper("{$supplier}_url"));

            // dd(strtoupper("{$supplier}_url"));
        if (empty($url)) {
            throw new \RuntimeException("URL not configured for supplier: {$supplier}");
        }

        return $url;
    }

    protected function prepareSupplierParams(string $supplier, array $params): array
    {
        return [
            'location' => $params['location'],
            'check_in' => $params['check_in'],
            'check_out' => $params['check_out'],
            'guests' => $params['guests'] ?? 1,
        ];
    }

    protected function processResponses(array $responses): array
    {
        $results = [];

        foreach ($responses as $supplier => $response) {
            if ($response['state'] === 'fulfilled') {
                $data = json_decode($response['value']->getBody(), true);
                $results[$supplier] = $data['hotels'] ?? [];
            } else {
                Log::warning("Supplier {$supplier} request failed");
            }
        }

        return $results;
    }
}
