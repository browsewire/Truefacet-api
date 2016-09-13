<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RewardpointsAccount
 */
class RewardpointsAccount extends Model
{
    protected $table = 'rewardpoints_account';

    protected $primaryKey = 'rewardpoints_account_id';

	public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'store_id',
        'order_id',
        'points_current',
        'points_spent',
        'rewardpoints_description',
        'rewardpoints_linker',
        'date_start',
        'date_end',
        'convertion_rate',
        'rewardpoints_referral_id',
        'rewardpoints_status',
        'rewardpoints_state',
        'date_order',
        'date_insertion',
        'period',
        'object_name'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCustomerId() {
		return $this->customer_id;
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
	public function getOrderId() {
		return $this->order_id;
	}

	/**
	 * @return mixed
	 */
	public function getPointsCurrent() {
		return $this->points_current;
	}

	/**
	 * @return mixed
	 */
	public function getPointsSpent() {
		return $this->points_spent;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsDescription() {
		return $this->rewardpoints_description;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsLinker() {
		return $this->rewardpoints_linker;
	}

	/**
	 * @return mixed
	 */
	public function getDateStart() {
		return $this->date_start;
	}

	/**
	 * @return mixed
	 */
	public function getDateEnd() {
		return $this->date_end;
	}

	/**
	 * @return mixed
	 */
	public function getConvertionRate() {
		return $this->convertion_rate;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsReferralId() {
		return $this->rewardpoints_referral_id;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsStatus() {
		return $this->rewardpoints_status;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsState() {
		return $this->rewardpoints_state;
	}

	/**
	 * @return mixed
	 */
	public function getDateOrder() {
		return $this->date_order;
	}

	/**
	 * @return mixed
	 */
	public function getDateInsertion() {
		return $this->date_insertion;
	}

	/**
	 * @return mixed
	 */
	public function getPeriod() {
		return $this->period;
	}

	/**
	 * @return mixed
	 */
	public function getObjectName() {
		return $this->object_name;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerId($value) {
		$this->customer_id = $value;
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
	public function setOrderId($value) {
		$this->order_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPointsCurrent($value) {
		$this->points_current = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPointsSpent($value) {
		$this->points_spent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsDescription($value) {
		$this->rewardpoints_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsLinker($value) {
		$this->rewardpoints_linker = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDateStart($value) {
		$this->date_start = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDateEnd($value) {
		$this->date_end = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConvertionRate($value) {
		$this->convertion_rate = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsReferralId($value) {
		$this->rewardpoints_referral_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsStatus($value) {
		$this->rewardpoints_status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsState($value) {
		$this->rewardpoints_state = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDateOrder($value) {
		$this->date_order = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDateInsertion($value) {
		$this->date_insertion = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPeriod($value) {
		$this->period = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setObjectName($value) {
		$this->object_name = $value;
		return $this;
	}



}