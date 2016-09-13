<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CronSchedule
 */
class CronSchedule extends Model
{
    protected $table = 'cron_schedule';

    protected $primaryKey = 'schedule_id';

	public $timestamps = true;

    protected $fillable = [
        'job_code',
        'status',
        'messages',
        'scheduled_at',
        'executed_at',
        'finished_at'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getJobCode() {
		return $this->job_code;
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
	public function getMessages() {
		return $this->messages;
	}

	/**
	 * @return mixed
	 */
	public function getScheduledAt() {
		return $this->scheduled_at;
	}

	/**
	 * @return mixed
	 */
	public function getExecutedAt() {
		return $this->executed_at;
	}

	/**
	 * @return mixed
	 */
	public function getFinishedAt() {
		return $this->finished_at;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setJobCode($value) {
		$this->job_code = $value;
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
	public function setMessages($value) {
		$this->messages = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setScheduledAt($value) {
		$this->scheduled_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExecutedAt($value) {
		$this->executed_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFinishedAt($value) {
		$this->finished_at = $value;
		return $this;
	}



}