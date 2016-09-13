<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ConsignmentData
 */
class ConsignmentData extends Model
{
    protected $table = 'consignment_data';

    public $timestamps = false;

    protected $fillable = [
        'emailid',
        'firstname',
        'lastname',
        'address1',
        'address2',
        'country',
        'city',
        'state',
        'zipcode',
        'phone',
        'brand_detail',
        'noofproduct',
        'status',
        'created_date',
        'img_name',
        'brand_name',
        'utm_data'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEmailid() {
		return $this->emailid;
	}

	/**
	 * @return mixed
	 */
	public function getFirstname() {
		return $this->firstname;
	}

	/**
	 * @return mixed
	 */
	public function getLastname() {
		return $this->lastname;
	}

	/**
	 * @return mixed
	 */
	public function getAddress1() {
		return $this->address1;
	}

	/**
	 * @return mixed
	 */
	public function getAddress2() {
		return $this->address2;
	}

	/**
	 * @return mixed
	 */
	public function getCountry() {
		return $this->country;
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
	public function getState() {
		return $this->state;
	}

	/**
	 * @return mixed
	 */
	public function getZipcode() {
		return $this->zipcode;
	}

	/**
	 * @return mixed
	 */
	public function getPhone() {
		return $this->phone;
	}

	/**
	 * @return mixed
	 */
	public function getBrandDetail() {
		return $this->brand_detail;
	}

	/**
	 * @return mixed
	 */
	public function getNoofproduct() {
		return $this->noofproduct;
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
	public function getCreatedDate() {
		return $this->created_date;
	}

	/**
	 * @return mixed
	 */
	public function getImgName() {
		return $this->img_name;
	}

	/**
	 * @return mixed
	 */
	public function getBrandName() {
		return $this->brand_name;
	}

	/**
	 * @return mixed
	 */
	public function getUtmData() {
		return $this->utm_data;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEmailid($value) {
		$this->emailid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFirstname($value) {
		$this->firstname = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLastname($value) {
		$this->lastname = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAddress1($value) {
		$this->address1 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAddress2($value) {
		$this->address2 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCountry($value) {
		$this->country = $value;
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
	public function setState($value) {
		$this->state = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setZipcode($value) {
		$this->zipcode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPhone($value) {
		$this->phone = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrandDetail($value) {
		$this->brand_detail = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNoofproduct($value) {
		$this->noofproduct = $value;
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
	public function setCreatedDate($value) {
		$this->created_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setImgName($value) {
		$this->img_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrandName($value) {
		$this->brand_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUtmData($value) {
		$this->utm_data = $value;
		return $this;
	}



}