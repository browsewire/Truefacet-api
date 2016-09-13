<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DataflowProfileHistory
 */
class DataflowProfileHistory extends Model
{
    protected $table = 'dataflow_profile_history';

    protected $primaryKey = 'history_id';

	public $timestamps = true;

    protected $fillable = [
        'profile_id',
        'action_code',
        'user_id',
        'performed_at'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getProfileId() {
		return $this->profile_id;
	}

	/**
	 * @return mixed
	 */
	public function getActionCode() {
		return $this->action_code;
	}

	/**
	 * @return mixed
	 */
	public function getUserId() {
		return $this->user_id;
	}

	/**
	 * @return mixed
	 */
	public function getPerformedAt() {
		return $this->performed_at;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setProfileId($value) {
		$this->profile_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setActionCode($value) {
		$this->action_code = $value;
		return $this;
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
	public function setPerformedAt($value) {
		$this->performed_at = $value;
		return $this;
	}



}