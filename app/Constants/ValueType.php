<?php
namespace App\Constants;

use LogicException;

class ValueType {
    const __default = self::VARCHAR;

    const DATETIME = 'datetime';
    const DECIMAL = 'decimal';
    const INT = 'int';
    const TEXT = 'text';
    const VARCHAR = 'varchar';

    public function __construct()
    {
        throw new LogicException("This class cannot be instantiated. Only holds constants.");
    }
}