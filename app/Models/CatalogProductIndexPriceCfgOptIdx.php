<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductIndexPriceCfgOptIdx
 */
class CatalogProductIndexPriceCfgOptIdx extends Model
{
    protected $table = 'catalog_product_index_price_cfg_opt_idx';

    public $timestamps = false;

    protected $fillable = [
        'entity_id',
        'customer_group_id',
        'website_id',
        'min_price',
        'max_price',
        'tier_price',
        'group_price'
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
	public function getGroupPrice() {
		return $this->group_price;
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
	public function setGroupPrice($value) {
		$this->group_price = $value;
		return $this;
	}



}