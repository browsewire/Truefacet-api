<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproStopQueue
 */
class M2eproStopQueue extends Model
{
    protected $table = 'm2epro_stop_queue';

    public $timestamps = false;

    protected $fillable = [
        'item_data',
        'account_hash',
        'marketplace_id',
        'component_mode',
        'is_processed',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getItemData() {
		return $this->item_data;
	}

	/**
	 * @return mixed
	 */
	public function getAccountHash() {
		return $this->account_hash;
	}

	/**
	 * @return mixed
	 */
	public function getMarketplaceId() {
		return $this->marketplace_id;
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
	public function getIsProcessed() {
		return $this->is_processed;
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
	public function setItemData($value) {
		$this->item_data = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAccountHash($value) {
		$this->account_hash = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMarketplaceId($value) {
		$this->marketplace_id = $value;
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
	public function setIsProcessed($value) {
		$this->is_processed = $value;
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