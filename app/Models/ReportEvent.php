<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ReportEvent
 */
class ReportEvent extends Model
{
    protected $table = 'report_event';

    protected $primaryKey = 'event_id';

	public $timestamps = true;

    protected $fillable = [
        'logged_at',
        'event_type_id',
        'object_id',
        'subject_id',
        'subtype',
        'store_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getLoggedAt() {
		return $this->logged_at;
	}

	/**
	 * @return mixed
	 */
	public function getEventTypeId() {
		return $this->event_type_id;
	}

	/**
	 * @return mixed
	 */
	public function getObjectId() {
		return $this->object_id;
	}

	/**
	 * @return mixed
	 */
	public function getSubjectId() {
		return $this->subject_id;
	}

	/**
	 * @return mixed
	 */
	public function getSubtype() {
		return $this->subtype;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setLoggedAt($value) {
		$this->logged_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEventTypeId($value) {
		$this->event_type_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setObjectId($value) {
		$this->object_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubjectId($value) {
		$this->subject_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubtype($value) {
		$this->subtype = $value;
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



}