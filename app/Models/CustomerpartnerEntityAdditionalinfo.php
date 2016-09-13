<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerpartnerEntityAdditionalinfo
 */
class CustomerpartnerEntityAdditionalinfo extends Model
{
    protected $table = 'customerpartner_entity_additionalinfo';

    protected $primaryKey = 'addinfoid';

	public $timestamps = false;

    protected $fillable = [
        'userid',
        'address',
        'postalcode',
        'city',
        'area',
        'addurl',
        'price',
        'additional',
        'mobile'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getUserid() {
		return $this->userid;
	}

	/**
	 * @return mixed
	 */
	public function getAddress() {
		return $this->address;
	}

	/**
	 * @return mixed
	 */
	public function getPostalcode() {
		return $this->postalcode;
	}

	/**
	 * @return mixed
	 */
	public function getCity() {
		return $this->city;
	}

	/**
	 * @return mixed
	 */
	public function getArea() {
		return $this->area;
	}

	/**
	 * @return mixed
	 */
	public function getAddurl() {
		return $this->addurl;
	}

	/**
	 * @return mixed
	 */
	public function getPrice() {
		return $this->price;
	}

	/**
	 * @return mixed
	 */
	public function getAdditional() {
		return $this->additional;
	}

	/**
	 * @return mixed
	 */
	public function getMobile() {
		return $this->mobile;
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
	public function setAddress($value) {
		$this->address = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPostalcode($value) {
		$this->postalcode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCity($value) {
		$this->city = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setArea($value) {
		$this->area = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAddurl($value) {
		$this->addurl = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPrice($value) {
		$this->price = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMobile($value) {
		$this->mobile = $value;
		return $this;
	}



}