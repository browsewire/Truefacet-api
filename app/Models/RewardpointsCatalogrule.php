<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RewardpointsCatalogrules
 */
class RewardpointsCatalogrules extends Model
{
    protected $table = 'rewardpoints_catalogrules';

    protected $primaryKey = 'rule_id';

	public $timestamps = false;

    protected $fillable = [
        'title',
        'status',
        'website_ids',
        'customer_group_ids',
        'action_type',
        'conditions_serialized',
        'from_date',
        'to_date',
        'labels',
        'labels_summary',
        'sort_order',
        'points',
        'rule_type'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
	}

	/**
	 * @return mixed
	 */
	public function getWebsiteIds() {
		return $this->website_ids;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerGroupIds() {
		return $this->customer_group_ids;
	}

	/**
	 * @return mixed
	 */
	public function getActionType() {
		return $this->action_type;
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
	public function getLabels() {
		return $this->labels;
	}

	/**
	 * @return mixed
	 */
	public function getLabelsSummary() {
		return $this->labels_summary;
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
	public function getPoints() {
		return $this->points;
	}

	/**
	 * @return mixed
	 */
	public function getRuleType() {
		return $this->rule_type;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTitle($value) {
		$this->title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWebsiteIds($value) {
		$this->website_ids = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerGroupIds($value) {
		$this->customer_group_ids = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setActionType($value) {
		$this->action_type = $value;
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
	public function setLabels($value) {
		$this->labels = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLabelsSummary($value) {
		$this->labels_summary = $value;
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
	public function setPoints($value) {
		$this->points = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRuleType($value) {
		$this->rule_type = $value;
		return $this;
	}



}