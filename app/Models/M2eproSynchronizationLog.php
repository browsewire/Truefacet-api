<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproSynchronizationLog
 */
class M2eproSynchronizationLog extends Model
{
    protected $table = 'm2epro_synchronization_log';

    public $timestamps = false;

    protected $fillable = [
        'operation_history_id',
        'task',
        'initiator',
        'creator',
        'type',
        'priority',
        'description',
        'component_mode',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getOperationHistoryId() {
		return $this->operation_history_id;
	}

	/**
	 * @return mixed
	 */
	public function getTask() {
		return $this->task;
	}

	/**
	 * @return mixed
	 */
	public function getInitiator() {
		return $this->initiator;
	}

	/**
	 * @return mixed
	 */
	public function getCreator() {
		return $this->creator;
	}

	/**
	 * @return mixed
	 */
	public function getType() {
		return $this->type;
	}

	/**
	 * @return mixed
	 */
	public function getPriority() {
		return $this->priority;
	}

	/**
	 * @return mixed
	 */
	public function getDescription() {
		return $this->description;
	}

	/**
	 * @return mixed
	 */
	public function getComponentMode() {
		return $this->component_mode;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateDate() {
		return $this->update_date;
	}

	/**
	 * @return mixed
	 */
	public function getCreateDate() {
		return $this->create_date;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setOperationHistoryId($value) {
		$this->operation_history_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTask($value) {
		$this->task = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInitiator($value) {
		$this->initiator = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreator($value) {
		$this->creator = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setType($value) {
		$this->type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriority($value) {
		$this->priority = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDescription($value) {
		$this->description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setComponentMode($value) {
		$this->component_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateDate($value) {
		$this->update_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreateDate($value) {
		$this->create_date = $value;
		return $this;
	}



}