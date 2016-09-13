<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductIndexPriceBundleTmp
 */
class CatalogProductIndexPriceBundleTmp extends Model
{
    protected $table = 'catalog_product_index_price_bundle_tmp';

    public $timestamps = false;

    protected $fillable = [
        'entity_id',
        'customer_group_id',
        'website_id',
        'tax_class_id',
        'price_type',
        'special_price',
        'tier_percent',
        'orig_price',
        'price',
        'min_price',
        'max_price',
        'tier_price',
        'base_tier',
        'group_price',
        'base_group_price',
        'group_price_percent'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEntityId() {
		return $this->entity_id;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerGroupId() {
		return $this->customer_group_id;
	}

	/**
	 * @return mixed
	 */
	public function getWebsiteId() {
		return $this->website_id;
	}

	/**
	 * @return mixed
	 */
	public function getTaxClassId() {
		return $this->tax_class_id;
	}

	/**
	 * @return mixed
	 */
	public function getPriceType() {
		return $this->price_type;
	}

	/**
	 * @return mixed
	 */
	public function getSpecialPrice() {
		return $this->special_price;
	}

	/**
	 * @return mixed
	 */
	public function getTierPercent() {
		return $this->tier_percent;
	}

	/**
	 * @return mixed
	 */
	public function getOrigPrice() {
		return $this->orig_price;
	}

	/**
	 * @return mixed
	 */
	public function getPrice() {
		return $this->price;
	}

	/**
	 * @return mixed
	 */
	public function getMinPrice() {
		return $this->min_price;
	}

	/**
	 * @return mixed
	 */
	public function getMaxPrice() {
		return $this->max_price;
	}

	/**
	 * @return mixed
	 */
	public function getTierPrice() {
		return $this->tier_price;
	}

	/**
	 * @return mixed
	 */
	public function getBaseTier() {
		return $this->base_tier;
	}

	/**
	 * @return mixed
	 */
	public function getGroupPrice() {
		return $this->group_price;
	}

	/**
	 * @return mixed
	 */
	public function getBaseGroupPrice() {
		return $this->base_group_price;
	}

	/**
	 * @return mixed
	 */
	public function getGroupPricePercent() {
		return $this->group_price_percent;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityId($value) {
		$this->entity_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerGroupId($value) {
		$this->customer_group_id = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxClassId($value) {
		$this->tax_class_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceType($value) {
		$this->price_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSpecialPrice($value) {
		$this->special_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTierPercent($value) {
		$this->tier_percent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrigPrice($value) {
		$this->orig_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPrice($value) {
		$this->price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMinPrice($value) {
		$this->min_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMaxPrice($value) {
		$this->max_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTierPrice($value) {
		$this->tier_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseTier($value) {
		$this->base_tier = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGroupPrice($value) {
		$this->group_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseGroupPrice($value) {
		$this->base_group_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGroupPricePercent($value) {
		$this->group_price_percent = $value;
		return $this;
	}



}