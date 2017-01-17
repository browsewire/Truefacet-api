<?php

namespace App\Exceptions\Models;

use App\Exceptions\JsonableException;

/**
 * Class ModelNotFoundException
 *
 * Creates a more useful HttpException message when a specific model is not found
 *
 * @package App\Exceptions\Models
 */
class InvalidAttributeValue extends JsonableException{
    /**
     * @inheritdoc
     */
    public function __construct($attribCode, $attribValue, $additionalMsg = null, $httpStatusCode = 422, array $headers = []) {
        $message = "Attribute of '$attribCode' has invalid value: $attribValue";
        if($additionalMsg){
            $message .= '. '.$additionalMsg;
        }

        parent::__construct($message, $httpStatusCode, $headers);
    }
}