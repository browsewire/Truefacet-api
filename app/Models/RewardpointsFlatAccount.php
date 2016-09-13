<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RewardpointsFlatAccount
 */
class RewardpointsFlatAccount extends Model
{
    protected $table = 'rewardpoints_flat_account';

    protected $primaryKey = 'flat_account_id';

	public $timestamps = false;

    protected $fillable = [
        'user_id',
        'store_id',
        'points_collected',
        'points_used',
        'points_waiting',
        'points_current',
        'points_lost',
        'notification_qty',
        'notification_date',
        'last_check'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getUserId() {
		return $this->user_id;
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
	public function getPointsCollected() {
		return $this->points_collected;
	}

	/**
	 * @return mixed
	 */
	public function getPointsUsed() {
		return $this->points_used;
	}

	/**
	 * @return mixed
	 */
	public function getPointsWaiting() {
		return $this->points_waiting;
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
	public function getPointsLost() {
		return $this->points_lost;
	}

	/**
	 * @return mixed
	 */
	public function getNotificationQty() {
		return $this->notification_qty;
	}

	/**
	 * @return mixed
	 */
	public function getNotificationDate() {
		return $this->notification_date;
	}

	/**
	 * @return mixed
	 */
	public function getLastCheck() {
		return $this->last_check;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setUserId($value) {
		$this->user_id = $value;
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
	public function setPointsCollected($value) {
		$this->points_collected = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPointsUsed($value) {
		$this->points_used = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPointsWaiting($value) {
		$this->points_waiting = $value;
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
	public function setPointsLost($value) {
		$this->points_lost = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNotificationQty($value) {
		$this->notification_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNotificationDate($value) {
		$this->notification_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLastCheck($value) {
		$this->last_check = $value;
		return $this;
	}



}