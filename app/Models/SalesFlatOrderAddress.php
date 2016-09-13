<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatOrderAddress
 */
class SalesFlatOrderAddress extends Model
{
    protected $table = 'sales_flat_order_address';

    protected $primaryKey = 'entity_id';

	public $timestamps = false;

    protected $fillable = [
        'parent_id',
        'customer_address_id',
        'quote_address_id',
        'region_id',
        'customer_id',
        'fax',
        'region',
        'postcode',
        'lastname',
        'street',
        'city',
        'email',
        'telephone',
        'country_id',
        'firstname',
        'address_type',
        'prefix',
        'middlename',
        'suffix',
        'company',
        'address_id',
        'gift_message_id',
        'tax_id',
        'vat_id',
        'vat_is_valid',
        'vat_request_id',
        'vat_request_date',
        'vat_request_success'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getParentId() {
		return $this->parent_id;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerAddressId() {
		return $this->customer_address_id;
	}

	/**
	 * @return mixed
	 */
	public function getQuoteAddressId() {
		return $this->quote_address_id;
	}

	/**
	 * @return mixed
	 */
	public function getRegionId() {
		return $this->region_id;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerId() {
		return $this->customer_id;
	}

	/**
	 * @return mixed
	 */
	public function getFax() {
		return $this->fax;
	}

	/**
	 * @return mixed
	 */
	public function getRegion() {
		return $this->region;
	}

	/**
	 * @return mixed
	 */
	public function getPostcode() {
		return $this->postcode;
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
	public function getStreet() {
		return $this->street;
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
	public function getEmail() {
		return $this->email;
	}

	/**
	 * @return mixed
	 */
	public function getTelephone() {
		return $this->telephone;
	}

	/**
	 * @return mixed
	 */
	public function getCountryId() {
		return $this->country_id;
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
	public function getAddressType() {
		return $this->address_type;
	}

	/**
	 * @return mixed
	 */
	public function getPrefix() {
		return $this->prefix;
	}

	/**
	 * @return mixed
	 */
	public function getMiddlename() {
		return $this->middlename;
	}

	/**
	 * @return mixed
	 */
	public function getSuffix() {
		return $this->suffix;
	}

	/**
	 * @return mixed
	 */
	public function getCompany() {
		return $this->company;
	}

	/**
	 * @return mixed
	 */
	public function getAddressId() {
		return $this->address_id;
	}

	/**
	 * @return mixed
	 */
	public function getGiftMessageId() {
		return $this->gift_message_id;
	}

	/**
	 * @return mixed
	 */
	public function getTaxId() {
		return $this->tax_id;
	}

	/**
	 * @return mixed
	 */
	public function getVatId() {
		return $this->vat_id;
	}

	/**
	 * @return mixed
	 */
	public function getVatIsValid() {
		return $this->vat_is_valid;
	}

	/**
	 * @return mixed
	 */
	public function getVatRequestId() {
		return $this->vat_request_id;
	}

	/**
	 * @return mixed
	 */
	public function getVatRequestDate() {
		return $this->vat_request_date;
	}

	/**
	 * @return mixed
	 */
	public function getVatRequestSuccess() {
		return $this->vat_request_success;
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
	public function setCustomerAddressId($value) {
		$this->customer_address_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQuoteAddressId($value) {
		$this->quote_address_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRegionId($value) {
		$this->region_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerId($value) {
		$this->customer_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFax($value) {
		$this->fax = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRegion($value) {
		$this->region = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPostcode($value) {
		$this->postcode = $value;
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
	public function setStreet($value) {
		$this->street = $value;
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
	public function setEmail($value) {
		$this->email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTelephone($value) {
		$this->telephone = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCountryId($value) {
		$this->country_id = $value;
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
	public function setAddressType($value) {
		$this->address_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPrefix($value) {
		$this->prefix = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMiddlename($value) {
		$this->middlename = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSuffix($value) {
		$this->suffix = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCompany($value) {
		$this->company = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAddressId($value) {
		$this->address_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGiftMessageId($value) {
		$this->gift_message_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxId($value) {
		$this->tax_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVatId($value) {
		$this->vat_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVatIsValid($value) {
		$this->vat_is_valid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVatRequestId($value) {
		$this->vat_request_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVatRequestDate($value) {
		$this->vat_request_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVatRequestSuccess($value) {
		$this->vat_request_success = $value;
		return $this;
	}



}