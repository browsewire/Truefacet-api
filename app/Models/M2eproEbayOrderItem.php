<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayOrderItem
 */
class M2eproEbayOrderItem extends Model
{
    protected $table = 'm2epro_ebay_order_item';

    protected $primaryKey = 'order_item_id';

	public $timestamps = false;

    protected $fillable = [
        'transaction_id',
        'selling_manager_id',
        'item_id',
        'title',
        'sku',
        'price',
        'qty_purchased',
        'tax_details',
        'final_fee',
        'variation_details',
        'tracking_details',
        'unpaid_item_process_state'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTransactionId() {
		return $this->transaction_id;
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
	public function getItemId() {
		return $this->item_id;
	}

	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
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
	public function getPrice() {
		return $this->price;
	}

	/**
	 * @return mixed
	 */
	public function getQtyPurchased() {
		return $this->qty_purchased;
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
	public function getFinalFee() {
		return $this->final_fee;
	}

	/**
	 * @return mixed
	 */
	public function getVariationDetails() {
		return $this->variation_details;
	}

	/**
	 * @return mixed
	 */
	public function getTrackingDetails() {
		return $this->tracking_details;
	}

	/**
	 * @return mixed
	 */
	public function getUnpaidItemProcessState() {
		return $this->unpaid_item_process_state;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTransactionId($value) {
		$this->transaction_id = $value;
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
	public function setItemId($value) {
		$this->item_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTitle($value) {
		$this->title = $value;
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
	public function setPrice($value) {
		$this->price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyPurchased($value) {
		$this->qty_purchased = $value;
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
	public function setFinalFee($value) {
		$this->final_fee = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVariationDetails($value) {
		$this->variation_details = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTrackingDetails($value) {
		$this->tracking_details = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUnpaidItemProcessState($value) {
		$this->unpaid_item_process_state = $value;
		return $this;
	}



}