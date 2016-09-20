<?php

namespace App\Exceptions\Models;

use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Class ModelNotFoundException
 *
 * Creates a more useful HttpException message when a specific model is not found
 *
 * @package App\Exceptions\Models
 */
class ModelNotFoundException extends HttpException {

    /**
     * @inheritdoc
     */
    public function __construct($model, $additionalMsg = null, $code = 404) {
        $message = 'Model ('.get_class($model).') not found';
        if($additionalMsg){
            $message .= '. '.$additionalMsg;
        }
        parent::__construct($code, $message);
    }
}