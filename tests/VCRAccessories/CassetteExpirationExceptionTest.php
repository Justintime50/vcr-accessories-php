<?php

namespace VCRAccessories\Tests\VCRAccessories;

use PHPUnit\Framework\TestCase;
use VCRAccessories\CassetteExpirationException;

class CassetteExpirationExceptionTest extends TestCase
{
    /**
     * Test that CassetteExpirationException retains its message.
     */
    public function testAllAccessories(): void
    {
        $this->expectException(CassetteExpirationException::class);
        $this->expectExceptionMessage('Cassette has expired!');

        throw new CassetteExpirationException('Cassette has expired!');
    }
}
