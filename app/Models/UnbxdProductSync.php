<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UnbxdProductSync
 */
class UnbxdProductSync extends Model
{
    protected $table = 'unbxd_product_sync';

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'website_id',
        'synced',
        'updated_time',
        'sync_time',
        'operation'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getWebsiteId() {
		return $this->website_id;
	}

	/**
	 * @return mixed
	 */
	public function getSynced() {
		return $this->synced;
	}

	/**
	 * @return mixed
	 */
	public function getUpdatedTime() {
		return $this->updated_time;
	}

	/**
	 * @return mixed
	 */
	public function getSyncTime() {
		return $this->sync_time;
	}

	/**
	 * @return mixed
	 */
	public function getOperation() {
		return $this->operation;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductId($value) {
		$this->product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWebsiteId($value) {
		$this->website_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSynced($value) {
		$this->synced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdatedTime($value) {
		$this->updated_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSyncTime($value) {
		$this->sync_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOperation($value) {
		$this->operation = $value;
		return $this;
	}



}