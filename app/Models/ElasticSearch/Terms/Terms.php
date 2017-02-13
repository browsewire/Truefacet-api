<?php

namespace App\Models\ElasticSearch\Terms;

use App\Models\ElasticSearch\Query;
use PHPFluent\ElasticQueryBuilder\Query as PHPFluentQuery;

/**
 * Used to search multiple terms. Each term is a "should", aka, "OR"
 */
class Terms extends PHPFluentQuery
{
    /**
     * @param string $label The attribute name
     * @param array  $value Array of attribute values
     */
    public function __construct($label, array $value){
        // Instead of using stdClass to force a json_encode into rendering "{}", use Query class instead
        $this->terms(new Query());
        $this->terms()->$label = $value;

        return $this->getRoot();
    }

    /**
     * @inheritdoc
     */
    public function getRoot()
    {
        // Remember the change the constructor function as well when changing this
        return $this->terms();
    }
}
