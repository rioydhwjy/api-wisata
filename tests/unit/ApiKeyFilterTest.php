<?php

use App\Filters\ApiKeyFilter;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\URI;
use CodeIgniter\HTTP\UserAgent;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ApiKeyFilterTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        unset($_ENV['API_KEY'], $_SERVER['API_KEY']);
        putenv('API_KEY');
    }

    protected function tearDown(): void
    {
        unset($_ENV['API_KEY'], $_SERVER['API_KEY']);
        putenv('API_KEY');
        parent::tearDown();
    }

    public function testMissingKeyReturns503(): void
    {
        $request = $this->requestWithApiKey('');

        $result = (new ApiKeyFilter())->before($request);

        $this->assertNotNull($result);
        $this->assertSame(503, $result->getStatusCode());
    }

    public function testInvalidKeyReturns401(): void
    {
        $_ENV['API_KEY'] = 'correct-api-key';
        $request = $this->requestWithApiKey('wrong-api-key');

        $result = (new ApiKeyFilter())->before($request);

        $this->assertNotNull($result);
        $this->assertSame(401, $result->getStatusCode());
    }

    public function testValidQuotedKeyAcceptsRequest(): void
    {
        $_ENV['API_KEY'] = '"correct-api-key"';
        $request = $this->requestWithApiKey('correct-api-key');

        $result = (new ApiKeyFilter())->before($request);

        $this->assertNull($result);
    }

    private function requestWithApiKey(string $apiKey): IncomingRequest
    {
        $request = new IncomingRequest(
            new \Config\App(),
            new URI('http://example.com/api/places'),
            null,
            new UserAgent(),
        );

        if ($apiKey !== '') {
            $request->setHeader('X-API-Key', $apiKey);
        }

        return $request;
    }
}
