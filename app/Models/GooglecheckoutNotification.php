<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class GooglecheckoutNotification
 */
class GooglecheckoutNotification extends Model
{
    protected $table = 'googlecheckout_notification';

    protected $primaryKey = 'serial_number';

	public $timestamps = true;

    protected $fillable = [
        'started_at',
        'status'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getStartedAt() {
		return $this->started_at;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setStartedAt($value) {
		$this->started_at = $value;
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



}