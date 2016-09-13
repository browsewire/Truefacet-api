<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerpartnerEntityData
 */
class CustomerpartnerEntityData extends Model
{
    protected $table = 'customerpartner_entity_data';

    public $timestamps = false;

    protected $fillable = [
        'producttype',
        'producttypecustom',
        'productid',
        'mageproductid',
        'userid',
        'wstoreids',
        'sku',
        'customerpartnerproductid',
        'category',
        'shippingtype',
        'shippingamount',
        'status'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getProducttype() {
		return $this->producttype;
	}

	/**
	 * @return mixed
	 */
	public function getProducttypecustom() {
		return $this->producttypecustom;
	}

	/**
	 * @return mixed
	 */
	public function getProductid() {
		return $this->productid;
	}

	/**
	 * @return mixed
	 */
	public function getMageproductid() {
		return $this->mageproductid;
	}

	/**
	 * @return mixed
	 */
	public function getUserid() {
		return $this->userid;
	}

	/**
	 * @return mixed
	 */
	public function getWstoreids() {
		return $this->wstoreids;
	}

	/**
	 * @return mixed
	 */
	public function getSku() {
		return $this->sku;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerpartnerproductid() {
		return $this->customerpartnerproductid;
	}

	/**
	 * @return mixed
	 */
	public function getCategory() {
		return $this->category;
	}

	/**
	 * @return mixed
	 */
	public function getShippingtype() {
		return $this->shippingtype;
	}

	/**
	 * @return mixed
	 */
	public function getShippingamount() {
		return $this->shippingamount;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setProducttype($value) {
		$this->producttype = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProducttypecustom($value) {
		$this->producttypecustom = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductid($value) {
		$this->productid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMageproductid($value) {
		$this->mageproductid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUserid($value) {
		$this->userid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWstoreids($value) {
		$this->wstoreids = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSku($value) {
		$this->sku = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerpartnerproductid($value) {
		$this->customerpartnerproductid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategory($value) {
		$this->category = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingtype($value) {
		$this->shippingtype = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingamount($value) {
		$this->shippingamount = $value;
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



}