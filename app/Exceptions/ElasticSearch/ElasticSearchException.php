<?php

class ElasticSearchException extends Exception  {

    protected $severity;


    /**
     * @inheritdoc
     */
    public function __construct($message = "", $code = 0, $severity = 1) {
        parent::__construct($message, $code, $severity);
    }
}