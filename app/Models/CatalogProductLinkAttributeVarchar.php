<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductLinkAttributeVarchar
 */
class CatalogProductLinkAttributeVarchar extends Model
{
    protected $table = 'catalog_product_link_attribute_varchar';

    protected $primaryKey = 'value_id';

	public $timestamps = false;

    protected $fillable = [
        'product_link_attribute_id',
        'link_id',
        'value'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getProductLinkAttributeId() {
		return $this->product_link_attribute_id;
	}

	/**
	 * @return mixed
	 */
	public function getLinkId() {
		return $this->link_id;
	}

	/**
	 * @return mixed
	 */
	public function getValue() {
		return $this->value;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductLinkAttributeId($value) {
		$this->product_link_attribute_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkId($value) {
		$this->link_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValue($value) {
		$this->value = $value;
		return $this;
	}



}