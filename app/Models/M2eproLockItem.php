<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproLockItem
 */
class M2eproLockItem extends Model
{
    protected $table = 'm2epro_lock_item';

    public $timestamps = false;

    protected $fillable = [
        'nick',
        'parent_id',
        'kill_now',
        'data',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getNick() {
		return $this->nick;
	}

	/**
	 * @return mixed
	 */
	public function getParentId() {
		return $this->parent_id;
	}

	/**
	 * @return mixed
	 */
	public function getKillNow() {
		return $this->kill_now;
	}

	/**
	 * @return mixed
	 */
	public function getData() {
		return $this->data;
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
	public function setNick($value) {
		$this->nick = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setParentId($value) {
		$this->parent_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setKillNow($value) {
		$this->kill_now = $value;
		return $this;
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