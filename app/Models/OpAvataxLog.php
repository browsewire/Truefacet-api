<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class OpAvataxLog
 */
class OpAvataxLog extends Model
{
    protected $table = 'op_avatax_log';

    protected $primaryKey = 'log_id';

	public $timestamps = true;

    protected $fillable = [
        'store_id',
        'level',
        'type',
        'request',
        'result',
        'additional'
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
	public function getLevel() {
		return $this->level;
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
	public function getRequest() {
		return $this->request;
	}

	/**
	 * @return mixed
	 */
	public function getResult() {
		return $this->result;
	}

	/**
	 * @return mixed
	 */
	public function getAdditional() {
		return $this->additional;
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
	public function setLevel($value) {
		$this->level = $value;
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
	public function setRequest($value) {
		$this->request = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setResult($value) {
		$this->result = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdditional($value) {
		$this->additional = $value;
		return $this;
	}



}