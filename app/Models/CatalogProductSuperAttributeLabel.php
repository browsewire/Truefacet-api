<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductSuperAttributeLabel
 */
class CatalogProductSuperAttributeLabel extends Model
{
    protected $table = 'catalog_product_super_attribute_label';

    protected $primaryKey = 'value_id';

	public $timestamps = false;

    protected $fillable = [
        'product_super_attribute_id',
        'store_id',
        'use_default',
        'value'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getProductSuperAttributeId() {
		return $this->product_super_attribute_id;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getUseDefault() {
		return $this->use_default;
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
	public function setProductSuperAttributeId($value) {
		$this->product_super_attribute_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUseDefault($value) {
		$this->use_default = $value;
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