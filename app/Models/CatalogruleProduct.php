<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogruleProduct
 */
class CatalogruleProduct extends Model
{
    protected $table = 'catalogrule_product';

    protected $primaryKey = 'rule_product_id';

	public $timestamps = false;

    protected $fillable = [
        'rule_id',
        'from_time',
        'to_time',
        'customer_group_id',
        'product_id',
        'action_operator',
        'action_amount',
        'action_stop',
        'sort_order',
        'website_id',
        'sub_simple_action',
        'sub_discount_amount'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getRuleId() {
		return $this->rule_id;
	}

	/**
	 * @return mixed
	 */
	public function getFromTime() {
		return $this->from_time;
	}

	/**
	 * @return mixed
	 */
	public function getToTime() {
		return $this->to_time;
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
	public function getActionOperator() {
		return $this->action_operator;
	}

	/**
	 * @return mixed
	 */
	public function getActionAmount() {
		return $this->action_amount;
	}

	/**
	 * @return mixed
	 */
	public function getActionStop() {
		return $this->action_stop;
	}

	/**
	 * @return mixed
	 */
	public function getSortOrder() {
		return $this->sort_order;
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
	public function getSubSimpleAction() {
		return $this->sub_simple_action;
	}

	/**
	 * @return mixed
	 */
	public function getSubDiscountAmount() {
		return $this->sub_discount_amount;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setRuleId($value) {
		$this->rule_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFromTime($value) {
		$this->from_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setToTime($value) {
		$this->to_time = $value;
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
	public function setActionOperator($value) {
		$this->action_operator = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setActionAmount($value) {
		$this->action_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setActionStop($value) {
		$this->action_stop = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSortOrder($value) {
		$this->sort_order = $value;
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
	public function setSubSimpleAction($value) {
		$this->sub_simple_action = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubDiscountAmount($value) {
		$this->sub_discount_amount = $value;
		return $this;
	}



}