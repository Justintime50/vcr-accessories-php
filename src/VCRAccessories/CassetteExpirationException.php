<?php

namespace VCRAccessories;

class CassetteExpirationException extends \Exception
{
    /**
     * CassetteExpirationException constructor.
     */
    public function __construct(string $message = '')
    {
        parent::__construct($message);
    }
}
