<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class OpAvataxQueue
 */
class OpAvataxQueue extends Model
{
    protected $table = 'op_avatax_queue';

    public $timestamps = true;

    protected $fillable = [
        'store_id',
        'entity_id',
        'entity_increment_id',
        'type',
        'status',
        'attempt',
        'message'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getEntityId() {
		return $this->entity_id;
	}

	/**
	 * @return mixed
	 */
	public function getEntityIncrementId() {
		return $this->entity_increment_id;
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
	public function getStatus() {
		return $this->status;
	}

	/**
	 * @return mixed
	 */
	public function getAttempt() {
		return $this->attempt;
	}

	/**
	 * @return mixed
	 */
	public function getMessage() {
		return $this->message;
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
	public function setEntityId($value) {
		$this->entity_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityIncrementId($value) {
		$this->entity_increment_id = $value;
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
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAttempt($value) {
		$this->attempt = $value;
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



}