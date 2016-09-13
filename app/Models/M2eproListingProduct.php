<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproListingProduct
 */
class M2eproListingProduct extends Model
{
    protected $table = 'm2epro_listing_product';

    public $timestamps = false;

    protected $fillable = [
        'listing_id',
        'product_id',
        'status',
        'status_changer',
        'component_mode',
        'additional_data',
        'tried_to_list',
        'synch_status',
        'synch_reasons',
        'create_date',
        'update_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getListingId() {
		return $this->listing_id;
	}

	/**
	 * @return mixed
	 */
	public function getProductId() {
		return $this->product_id;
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
	public function getStatusChanger() {
		return $this->status_changer;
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
	public function getAdditionalData() {
		return $this->additional_data;
	}

	/**
	 * @return mixed
	 */
	public function getTriedToList() {
		return $this->tried_to_list;
	}

	/**
	 * @return mixed
	 */
	public function getSynchStatus() {
		return $this->synch_status;
	}

	/**
	 * @return mixed
	 */
	public function getSynchReasons() {
		return $this->synch_reasons;
	}

	/**
	 * @return mixed
	 */
	public function getCreateDate() {
		return $this->create_date;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateDate() {
		return $this->update_date;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setListingId($value) {
		$this->listing_id = $value;
		return $this;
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
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStatusChanger($value) {
		$this->status_changer = $value;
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
	public function setAdditionalData($value) {
		$this->additional_data = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTriedToList($value) {
		$this->tried_to_list = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSynchStatus($value) {
		$this->synch_status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSynchReasons($value) {
		$this->synch_reasons = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateDate($value) {
		$this->update_date = $value;
		return $this;
	}



}