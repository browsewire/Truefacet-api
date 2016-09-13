<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RewardpointsRule
 */
class RewardpointsRule extends Model
{
    protected $table = 'rewardpoints_rule';

    protected $primaryKey = 'rewardpoints_rule_id';

	public $timestamps = false;

    protected $fillable = [
        'rewardpoints_rule_name',
        'rewardpoints_rule_type',
        'rewardpoints_rule_test',
        'rewardpoints_rule_operator',
        'rewardpoints_rule_points',
        'rewardpoints_rule_extra',
        'website_ids',
        'rewardpoints_rule_start',
        'rewardpoints_rule_end',
        'rewardpoints_rule_activated'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getRewardpointsRuleName() {
		return $this->rewardpoints_rule_name;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsRuleType() {
		return $this->rewardpoints_rule_type;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsRuleTest() {
		return $this->rewardpoints_rule_test;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsRuleOperator() {
		return $this->rewardpoints_rule_operator;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsRulePoints() {
		return $this->rewardpoints_rule_points;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsRuleExtra() {
		return $this->rewardpoints_rule_extra;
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
	public function getRewardpointsRuleStart() {
		return $this->rewardpoints_rule_start;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsRuleEnd() {
		return $this->rewardpoints_rule_end;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsRuleActivated() {
		return $this->rewardpoints_rule_activated;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsRuleName($value) {
		$this->rewardpoints_rule_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsRuleType($value) {
		$this->rewardpoints_rule_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsRuleTest($value) {
		$this->rewardpoints_rule_test = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsRuleOperator($value) {
		$this->rewardpoints_rule_operator = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsRulePoints($value) {
		$this->rewardpoints_rule_points = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsRuleExtra($value) {
		$this->rewardpoints_rule_extra = $value;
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
	public function setRewardpointsRuleStart($value) {
		$this->rewardpoints_rule_start = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsRuleEnd($value) {
		$this->rewardpoints_rule_end = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsRuleActivated($value) {
		$this->rewardpoints_rule_activated = $value;
		return $this;
	}



}