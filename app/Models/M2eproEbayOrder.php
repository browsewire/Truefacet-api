<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayOrder
 */
class M2eproEbayOrder extends Model
{
    protected $table = 'm2epro_ebay_order';

    protected $primaryKey = 'order_id';

	public $timestamps = false;

    protected $fillable = [
        'ebay_order_id',
        'selling_manager_id',
        'buyer_name',
        'buyer_email',
        'buyer_user_id',
        'buyer_message',
        'buyer_tax_id',
        'paid_amount',
        'saved_amount',
        'currency',
        'checkout_status',
        'shipping_status',
        'payment_status',
        'shipping_details',
        'payment_details',
        'tax_details',
        'purchase_update_date',
        'purchase_create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEbayOrderId() {
		return $this->ebay_order_id;
	}

	/**
	 * @return mixed
	 */
	public function getSellingManagerId() {
		return $this->selling_manager_id;
	}

	/**
	 * @return mixed
	 */
	public function getBuyerName() {
		return $this->buyer_name;
	}

	/**
	 * @return mixed
	 */
	public function getBuyerEmail() {
		return $this->buyer_email;
	}

	/**
	 * @return mixed
	 */
	public function getBuyerUserId() {
		return $this->buyer_user_id;
	}

	/**
	 * @return mixed
	 */
	public function getBuyerMessage() {
		return $this->buyer_message;
	}

	/**
	 * @return mixed
	 */
	public function getBuyerTaxId() {
		return $this->buyer_tax_id;
	}

	/**
	 * @return mixed
	 */
	public function getPaidAmount() {
		return $this->paid_amount;
	}

	/**
	 * @return mixed
	 */
	public function getSavedAmount() {
		return $this->saved_amount;
	}

	/**
	 * @return mixed
	 */
	public function getCurrency() {
		return $this->currency;
	}

	/**
	 * @return mixed
	 */
	public function getCheckoutStatus() {
		return $this->checkout_status;
	}

	/**
	 * @return mixed
	 */
	public function getShippingStatus() {
		return $this->shipping_status;
	}

	/**
	 * @return mixed
	 */
	public function getPaymentStatus() {
		return $this->payment_status;
	}

	/**
	 * @return mixed
	 */
	public function getShippingDetails() {
		return $this->shipping_details;
	}

	/**
	 * @return mixed
	 */
	public function getPaymentDetails() {
		return $this->payment_details;
	}

	/**
	 * @return mixed
	 */
	public function getTaxDetails() {
		return $this->tax_details;
	}

	/**
	 * @return mixed
	 */
	public function getPurchaseUpdateDate() {
		return $this->purchase_update_date;
	}

	/**
	 * @return mixed
	 */
	public function getPurchaseCreateDate() {
		return $this->purchase_create_date;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEbayOrderId($value) {
		$this->ebay_order_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSellingManagerId($value) {
		$this->selling_manager_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBuyerName($value) {
		$this->buyer_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBuyerEmail($value) {
		$this->buyer_email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBuyerUserId($value) {
		$this->buyer_user_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBuyerMessage($value) {
		$this->buyer_message = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBuyerTaxId($value) {
		$this->buyer_tax_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPaidAmount($value) {
		$this->paid_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSavedAmount($value) {
		$this->saved_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCurrency($value) {
		$this->currency = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCheckoutStatus($value) {
		$this->checkout_status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingStatus($value) {
		$this->shipping_status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPaymentStatus($value) {
		$this->payment_status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingDetails($value) {
		$this->shipping_details = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPaymentDetails($value) {
		$this->payment_details = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxDetails($value) {
		$this->tax_details = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPurchaseUpdateDate($value) {
		$this->purchase_update_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPurchaseCreateDate($value) {
		$this->purchase_create_date = $value;
		return $this;
	}



}