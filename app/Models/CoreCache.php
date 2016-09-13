<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreCache
 */
class CoreCache extends Model
{
    protected $table = 'core_cache';

    public $timestamps = false;

    protected $fillable = [
        'data',
        'create_time',
        'update_time',
        'expire_time'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getData() {
		return $this->data;
	}

	/**
	 * @return mixed
	 */
	public function getCreateTime() {
		return $this->create_time;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateTime() {
		return $this->update_time;
	}

	/**
	 * @return mixed
	 */
	public function getExpireTime() {
		return $this->expire_time;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setData($value) {
		$this->data = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreateTime($value) {
		$this->create_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateTime($value) {
		$this->update_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExpireTime($value) {
		$this->expire_time = $value;
		return $this;
	}



}