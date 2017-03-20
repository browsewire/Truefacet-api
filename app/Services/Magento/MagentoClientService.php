<?php namespace App\Services\Magento;

use GuzzleHttp\Client;

/**
 * Class MagentoClientService
 * ---------------------------
 * Creates client connection to Magento for the purposes of tasks such as acting as a proxy for frontend
 * (Magento) API calls
 *
 * @package App\Services\Magento
 */
class MagentoClientService {
    const USER_AGENT = 'TruefacetAPI/v1';

    private $client = null;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    /**
     * Gets the underlying GuzzleHttp client
     * @return Client
     */
    public function getClient(){
        return $this->client;
    }
}