<?php

namespace VCRAccessories\Tests\VCRAccessories;

use PHPUnit\Framework\TestCase;
use VCRAccessories\CassetteSetup;

class CassetteSetupTest extends TestCase
{
    public function testSetupCassetteDirectory(): void
    {
        $rootDir = CASSETTE_DIR . '/mock';
        $mockDir = $rootDir . '/nested';
        $this->assertDirectoryDoesNotExist($mockDir);

        CassetteSetup::setupCassetteDirectory($mockDir);
        $this->assertDirectoryExists($mockDir);

        // Setting up an existing directory preserves its contents
        touch($mockDir . '/existing.yaml');
        CassetteSetup::setupCassetteDirectory($mockDir);
        $this->assertFileExists($mockDir . '/existing.yaml');

        unlink($mockDir . '/existing.yaml');
        rmdir($mockDir);
        rmdir($rootDir);
    }
}
