<?php

namespace App\Models\ElasticSearch\Options;

use ArrayObject;
use InvalidArgumentException;

/**
 * Class SortOrderOptions
 * @package App\Models\ElasticSearch\Options
 *
 * Used as an options array for ElasticSearch sort order
 *
 * @property string $order
 * @property string $missing
 * @property string $unmappedType
 */
class SortOrderOptions {
    const ORDER_ASC = 'asc';
    const ORDER_DESC = 'desc';

    /**
     * If any of the indices that are queried doesn’t have a mapping for a particular field then Elasticsearch will
     * handle it as if there was a mapping of this type (eg, 'long'), with all documents in this index having
     * no value for this field.
     */
    const UNMAPPED_TYPE_LONG = 'long';

    /**
     * The missing parameter specifies how docs which are missing the field should be treated: The missing value can be
     * set to _last, _first, or a custom value (that will be used for missing docs as the sort value).
     */
    const MISSING_FIRST = '_first';
    const MISSING_LAST = '_last';

    private $order = null;
    private $missing = null;
    private $unmappedType = null;

    public function __construct($order, $missing = self::MISSING_LAST, $unmapped_type = self::UNMAPPED_TYPE_LONG)
    {
        $this->order = $order;
        $this->missing = $missing;
        $this->unmappedType = $unmapped_type;
    }

    public function toArray(){
        return [
            'order' => $this->order,
            'missing' => $this->missing,
            'unmapped_type' => $this->unmappedType,
        ];
    }

    /**
     * The order of search results
     *
     * While other params are set via magic methods, this is a defined function so there's some validation
     *
     * @param string $order
     */
    public function setOrder(string $order){
        if($order !== self::ORDER_ASC && $order !== self::ORDER_DESC){
            throw new InvalidArgumentException("$order is not a valid sort order");
        }

        $this->order = $order;
    }

}