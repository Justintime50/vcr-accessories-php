<?php

namespace VCRAccessories\Tests\VCRAccessories;

use GuzzleHttp\Client;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Yaml\Yaml;
use VCR\VCR;
use VCRAccessories\CassetteExpirationException;
use VCRAccessories\CassetteSetup;

class EndToEndTest extends TestCase
{
    /**
     * Tests that we setup, use, scrub, and expire a cassette with the bare minimum config.
     */
    public function testAllAccessories(): void
    {
        $cassette = 'allAccessories.yaml';
        $path = CASSETTE_DIR . '/' . $cassette;
        $mode = VCR::configure()->getMode();

        CassetteSetup::setupVcrTests();

        try {
            CassetteSetup::setupCassette($cassette, 180, true);
            $client = new Client();
            $response = $client->request('GET', 'https://httpbingo.org/get', ['headers' => [
                'Accept' => 'application/json',
            ]]);
            $responseContents = json_decode((string) $response->getBody(), true);
            $this->assertIsArray($responseContents);
            VCR::eject();

            $recorded = Yaml::parseFile($path);
            $this->assertIsArray($recorded);
            $this->assertIsArray($recorded[0] ?? null);
            $recordedResponse = $recorded[0]['response'] ?? null;
            $this->assertIsArray($recordedResponse);
            $body = $recordedResponse['body'] ?? null;
            $this->assertIsString($body);
            $recordedBody = json_decode($body, true);
            $this->assertIsArray($recordedBody);
            $this->assertSame(REDACTED_STRING, $recordedBody['origin'] ?? null);

            VCR::configure()->setMode(VCR::MODE_NONE);
            CassetteSetup::setupCassette($cassette, 180, true);
            $replayed = $client->request('GET', 'https://httpbingo.org/get', ['headers' => [
                'Accept' => 'application/json',
            ]]);
            $replayedContents = json_decode((string) $replayed->getBody(), true);
            $this->assertIsArray($replayedContents);
            $this->assertSame(REDACTED_STRING, $replayedContents['origin'] ?? null);
            VCR::eject();

            touch($path, time() - 181 * 86400);
            clearstatcache(true, $path);
            $this->expectException(CassetteExpirationException::class);
            CassetteSetup::setupCassette($cassette, 180, true);
        } finally {
            VCR::configure()->setMode($mode);
            CassetteSetup::teardownVcrTests();
            if (file_exists($path)) {
                touch($path);
            }
        }
    }
}
