<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproOrderLog
 */
class M2eproOrderLog extends Model
{
    protected $table = 'm2epro_order_log';

    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'type',
        'initiator',
        'message',
        'component_mode',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getOrderId() {
		return $this->order_id;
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
	public function getInitiator() {
		return $this->initiator;
	}

	/**
	 * @return mixed
	 */
	public function getMessage() {
		return $this->message;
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
	public function getCreateDate() {
		return $this->create_date;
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
	public function setType($value) {
		$this->type = $value;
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
	public function setMessage($value) {
		$this->message = $value;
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
	public function setCreateDate($value) {
		$this->create_date = $value;
		return $this;
	}



}