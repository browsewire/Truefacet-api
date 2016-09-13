<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DataflowBatch
 */
class DataflowBatch extends Model
{
    protected $table = 'dataflow_batch';

    protected $primaryKey = 'batch_id';

	public $timestamps = true;

    protected $fillable = [
        'profile_id',
        'store_id',
        'adapter',
        'params'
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
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getAdapter() {
		return $this->adapter;
	}

	/**
	 * @return mixed
	 */
	public function getParams() {
		return $this->params;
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
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdapter($value) {
		$this->adapter = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setParams($value) {
		$this->params = $value;
		return $this;
	}



}