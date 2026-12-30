<?php

namespace VCRAccessories;

use VCR\VCR;

class CassetteSetup
{
    /**
     * Runs all the logic required to setup a VCR test.
     */
    public static function setupVcrTests(): void
    {
        VCR::turnOn();
    }

    /**
     * Runs all the logic required to teardown a VCR test.
     */
    public static function teardownVcrTests(): void
    {
        VCR::eject();
        VCR::turnOff();
    }

    /**
     * Inserts a cassette for use in tests and checks if it's expired.
     */
    public static function setupCassette(
        string $cassetteName,
        ?int $expirationDays = null,
        bool $expirationError = false
    ): void {
        if (isset($expirationDays)) {
            CassetteExpiration::checkExpiredCassette($cassetteName, $expirationDays, $expirationError);
        }

        VCR::insertCassette($cassetteName);
    }

    /**
     * Sets up the cassette directory if it does not yet exist.
     */
    public static function setupCassetteDirectory(string $cassetteDir): void
    {
        if (!file_exists($cassetteDir)) {
            mkdir($cassetteDir, 0755, true);
        }
    }
}
