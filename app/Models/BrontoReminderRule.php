<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoReminderRule
 */
class BrontoReminderRule extends Model
{
    protected $table = 'bronto_reminder_rule';

    protected $primaryKey = 'rule_id';

	public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'conditions_serialized',
        'condition_sql',
        'is_active',
        'salesrule_id',
        'product_recommendation_id',
        'schedule',
        'default_label',
        'default_description',
        'active_from',
        'active_to',
        'send_to',
        'send_limit'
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
	public function getConditionsSerialized() {
		return $this->conditions_serialized;
	}

	/**
	 * @return mixed
	 */
	public function getConditionSql() {
		return $this->condition_sql;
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
	public function getSalesruleId() {
		return $this->salesrule_id;
	}

	/**
	 * @return mixed
	 */
	public function getProductRecommendationId() {
		return $this->product_recommendation_id;
	}

	/**
	 * @return mixed
	 */
	public function getSchedule() {
		return $this->schedule;
	}

	/**
	 * @return mixed
	 */
	public function getDefaultLabel() {
		return $this->default_label;
	}

	/**
	 * @return mixed
	 */
	public function getDefaultDescription() {
		return $this->default_description;
	}

	/**
	 * @return mixed
	 */
	public function getActiveFrom() {
		return $this->active_from;
	}

	/**
	 * @return mixed
	 */
	public function getActiveTo() {
		return $this->active_to;
	}

	/**
	 * @return mixed
	 */
	public function getSendTo() {
		return $this->send_to;
	}

	/**
	 * @return mixed
	 */
	public function getSendLimit() {
		return $this->send_limit;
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
	public function setConditionsSerialized($value) {
		$this->conditions_serialized = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConditionSql($value) {
		$this->condition_sql = $value;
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
	public function setSalesruleId($value) {
		$this->salesrule_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductRecommendationId($value) {
		$this->product_recommendation_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSchedule($value) {
		$this->schedule = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDefaultLabel($value) {
		$this->default_label = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDefaultDescription($value) {
		$this->default_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setActiveFrom($value) {
		$this->active_from = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setActiveTo($value) {
		$this->active_to = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSendTo($value) {
		$this->send_to = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSendLimit($value) {
		$this->send_limit = $value;
		return $this;
	}



}