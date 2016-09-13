<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogruleProductPrice
 */
class CatalogruleProductPrice extends Model
{
    protected $table = 'catalogrule_product_price';

    protected $primaryKey = 'rule_product_price_id';

	public $timestamps = false;

    protected $fillable = [
        'rule_date',
        'customer_group_id',
        'product_id',
        'rule_price',
        'website_id',
        'latest_start_date',
        'earliest_end_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getRuleDate() {
		return $this->rule_date;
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
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getRulePrice() {
		return $this->rule_price;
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
	public function getLatestStartDate() {
		return $this->latest_start_date;
	}

	/**
	 * @return mixed
	 */
	public function getEarliestEndDate() {
		return $this->earliest_end_date;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setRuleDate($value) {
		$this->rule_date = $value;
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
	public function setProductId($value) {
		$this->product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRulePrice($value) {
		$this->rule_price = $value;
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
	public function setLatestStartDate($value) {
		$this->latest_start_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEarliestEndDate($value) {
		$this->earliest_end_date = $value;
		return $this;
	}



}