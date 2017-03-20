<?php

class MagentoClientServiceTest extends TestCase {

    /**
     * Ensure that the GuzzleHttp Client is being created properly, and that getClient() properly returns the Client
     *
     * @group magentoClient
     * @group magento
     *
     * @return void
     */
    public function testGetClient()
    {
        $clientService = App::make('App\Services\Magento\MagentoClientService');
        $client = $clientService->getClient();

        /** @var \GuzzleHttp\Psr7\Uri $uri */
        $uri = $client->getConfig('base_uri');
        $this->assertNotNull($uri);

        $fullUrl = $uri->getScheme() === '' && $uri->getHost() !== '' ? $uri->withScheme('http') : $uri;
        $this->assertEquals(config('magento.host'), $fullUrl);
    }

}
