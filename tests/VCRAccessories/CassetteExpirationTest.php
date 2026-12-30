<?php

namespace VCRAccessories\Tests\VCRAccessories;

use GuzzleHttp\Client;
use PHPUnit\Framework\TestCase;
use VCRAccessories\CassetteExpirationException;
use VCRAccessories\CassetteSetup;

class CassetteExpirationTest extends TestCase
{
    /**
     * Tests that fresh cassettes are accepted and expired cassettes warn or throw.
     */
    public function testCassetteExpirationWarning(): void
    {
        $cassette = 'cassetteExpirationWarning.yaml';
        $path = CASSETTE_DIR . '/' . $cassette;
        $log = CASSETTE_DIR . '/expiration.cache';
        $previousLog = ini_get('error_log');

        CassetteSetup::setupVcrTests();

        try {
            if (file_exists($path)) {
                touch($path);
            }
            CassetteSetup::setupCassette($cassette, 0, false);
            $client = new Client();
            $client->request('GET', 'https://httpbingo.org/get', ['headers' => ['Accept' => 'application/json']]);
            CassetteSetup::teardownVcrTests();
            CassetteSetup::setupVcrTests();

            file_put_contents($log, '');
            ini_set('error_log', $log);

            touch($path);
            clearstatcache(true, $path);
            CassetteSetup::setupCassette($cassette, 180, false);
            $this->assertSame('', file_get_contents($log));

            touch($path, time() - 2 * 86400);
            clearstatcache(true, $path);
            $message = "$path is older than 1 days and has expired. Please re-record the cassette.";

            CassetteSetup::setupCassette($cassette, 1, false);
            $warning = file_get_contents($log);
            $this->assertIsString($warning);
            $this->assertStringContainsString($message, $warning);

            try {
                CassetteSetup::setupCassette($cassette, 1, true);
                $this->fail('Expected the expired cassette to throw an exception.');
            } catch (CassetteExpirationException $error) {
                $this->assertSame($message, $error->getMessage());
            }
        } finally {
            ini_set('error_log', $previousLog === false ? '' : $previousLog);
            if (file_exists($log)) {
                unlink($log);
            }
            if (file_exists($path)) {
                touch($path);
            }
            CassetteSetup::teardownVcrTests();
        }
    }
}
