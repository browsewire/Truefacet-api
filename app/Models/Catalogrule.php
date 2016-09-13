<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Catalogrule
 */
class Catalogrule extends Model
{
    protected $table = 'catalogrule';

    protected $primaryKey = 'rule_id';

	public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'from_date',
        'to_date',
        'is_active',
        'conditions_serialized',
        'actions_serialized',
        'stop_rules_processing',
        'sort_order',
        'simple_action',
        'discount_amount',
        'sub_is_enable',
        'sub_simple_action',
        'sub_discount_amount'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getName() {
		return $this->name;
	}

	/**
	 * @return mixed
	 */
	public function getDescription() {
		return $this->description;
	}

	/**
	 * @return mixed
	 */
	public function getFromDate() {
		return $this->from_date;
	}

	/**
	 * @return mixed
	 */
	public function getToDate() {
		return $this->to_date;
	}

	/**
	 * @return mixed
	 */
	public function getIsActive() {
		return $this->is_active;
	}

	/**
	 * @return mixed
	 */
	public function getConditionsSerialized() {
		return $this->conditions_serialized;
	}

	/**
	 * @return mixed
	 */
	public function getActionsSerialized() {
		return $this->actions_serialized;
	}

	/**
	 * @return mixed
	 */
	public function getStopRulesProcessing() {
		return $this->stop_rules_processing;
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
	public function getSimpleAction() {
		return $this->simple_action;
	}

	/**
	 * @return mixed
	 */
	public function getDiscountAmount() {
		return $this->discount_amount;
	}

	/**
	 * @return mixed
	 */
	public function getSubIsEnable() {
		return $this->sub_is_enable;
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
	public function setName($value) {
		$this->name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDescription($value) {
		$this->description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFromDate($value) {
		$this->from_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setToDate($value) {
		$this->to_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsActive($value) {
		$this->is_active = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConditionsSerialized($value) {
		$this->conditions_serialized = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setActionsSerialized($value) {
		$this->actions_serialized = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStopRulesProcessing($value) {
		$this->stop_rules_processing = $value;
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
	public function setSimpleAction($value) {
		$this->simple_action = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDiscountAmount($value) {
		$this->discount_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubIsEnable($value) {
		$this->sub_is_enable = $value;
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