<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RewardpointsReferral
 */
class RewardpointsReferral extends Model
{
    protected $table = 'rewardpoints_referral';

    protected $primaryKey = 'rewardpoints_referral_id';

	public $timestamps = false;

    protected $fillable = [
        'rewardpoints_referral_parent_id',
        'rewardpoints_referral_child_id',
        'rewardpoints_referral_email',
        'rewardpoints_referral_name',
        'rewardpoints_referral_status'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getRewardpointsReferralParentId() {
		return $this->rewardpoints_referral_parent_id;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsReferralChildId() {
		return $this->rewardpoints_referral_child_id;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsReferralEmail() {
		return $this->rewardpoints_referral_email;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsReferralName() {
		return $this->rewardpoints_referral_name;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsReferralStatus() {
		return $this->rewardpoints_referral_status;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsReferralParentId($value) {
		$this->rewardpoints_referral_parent_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsReferralChildId($value) {
		$this->rewardpoints_referral_child_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsReferralEmail($value) {
		$this->rewardpoints_referral_email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsReferralName($value) {
		$this->rewardpoints_referral_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsReferralStatus($value) {
		$this->rewardpoints_referral_status = $value;
		return $this;
	}



}