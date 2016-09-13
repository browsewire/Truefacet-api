<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproAmazonOrder
 */
class M2eproAmazonOrder extends Model
{
    protected $table = 'm2epro_amazon_order';

    protected $primaryKey = 'order_id';

	public $timestamps = false;

    protected $fillable = [
        'amazon_order_id',
        'is_afn_channel',
        'status',
        'buyer_name',
        'buyer_email',
        'shipping_service',
        'shipping_address',
        'shipping_price',
        'paid_amount',
        'tax_details',
        'discount_details',
        'qty_shipped',
        'qty_unshipped',
        'currency',
        'purchase_update_date',
        'purchase_create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAmazonOrderId() {
		return $this->amazon_order_id;
	}

	/**
	 * @return mixed
	 */
	public function getIsAfnChannel() {
		return $this->is_afn_channel;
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
	public function getShippingService() {
		return $this->shipping_service;
	}

	/**
	 * @return mixed
	 */
	public function getShippingAddress() {
		return $this->shipping_address;
	}

	/**
	 * @return mixed
	 */
	public function getShippingPrice() {
		return $this->shipping_price;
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
	public function getTaxDetails() {
		return $this->tax_details;
	}

	/**
	 * @return mixed
	 */
	public function getDiscountDetails() {
		return $this->discount_details;
	}

	/**
	 * @return mixed
	 */
	public function getQtyShipped() {
		return $this->qty_shipped;
	}

	/**
	 * @return mixed
	 */
	public function getQtyUnshipped() {
		return $this->qty_unshipped;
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
	public function setAmazonOrderId($value) {
		$this->amazon_order_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsAfnChannel($value) {
		$this->is_afn_channel = $value;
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
	public function setShippingService($value) {
		$this->shipping_service = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingAddress($value) {
		$this->shipping_address = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingPrice($value) {
		$this->shipping_price = $value;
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
	public function setTaxDetails($value) {
		$this->tax_details = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDiscountDetails($value) {
		$this->discount_details = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyShipped($value) {
		$this->qty_shipped = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyUnshipped($value) {
		$this->qty_unshipped = $value;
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