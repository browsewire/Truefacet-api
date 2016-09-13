<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductSuperAttributePricing
 */
class CatalogProductSuperAttributePricing extends Model
{
    protected $table = 'catalog_product_super_attribute_pricing';

    protected $primaryKey = 'value_id';

	public $timestamps = false;

    protected $fillable = [
        'product_super_attribute_id',
        'value_index',
        'is_percent',
        'pricing_value',
        'website_id'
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
	public function getValueIndex() {
		return $this->value_index;
	}

	/**
	 * @return mixed
	 */
	public function getIsPercent() {
		return $this->is_percent;
	}

	/**
	 * @return mixed
	 */
	public function getPricingValue() {
		return $this->pricing_value;
	}

	/**
	 * @return mixed
	 */
	public function getWebsiteId() {
		return $this->website_id;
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
	public function setValueIndex($value) {
		$this->value_index = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsPercent($value) {
		$this->is_percent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPricingValue($value) {
		$this->pricing_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWebsiteId($value) {
		$this->website_id = $value;
		return $this;
	}



}