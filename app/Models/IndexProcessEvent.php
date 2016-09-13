<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class IndexProcessEvent
 */
class IndexProcessEvent extends Model
{
    protected $table = 'index_process_event';

    public $timestamps = false;

    protected $fillable = [
        'process_id',
        'event_id',
        'status'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getProcessId() {
		return $this->process_id;
	}

	/**
	 * @return mixed
	 */
	public function getEventId() {
		return $this->event_id;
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
	public function setProcessId($value) {
		$this->process_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEventId($value) {
		$this->event_id = $value;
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