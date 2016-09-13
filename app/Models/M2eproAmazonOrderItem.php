<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproAmazonOrderItem
 */
class M2eproAmazonOrderItem extends Model
{
    protected $table = 'm2epro_amazon_order_item';

    protected $primaryKey = 'order_item_id';

	public $timestamps = false;

    protected $fillable = [
        'amazon_order_item_id',
        'title',
        'sku',
        'general_id',
        'is_isbn_general_id',
        'price',
        'gift_price',
        'gift_message',
        'gift_type',
        'tax_details',
        'discount_details',
        'currency',
        'qty_purchased'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAmazonOrderItemId() {
		return $this->amazon_order_item_id;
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
	public function getGeneralId() {
		return $this->general_id;
	}

	/**
	 * @return mixed
	 */
	public function getIsIsbnGeneralId() {
		return $this->is_isbn_general_id;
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
	public function getGiftPrice() {
		return $this->gift_price;
	}

	/**
	 * @return mixed
	 */
	public function getGiftMessage() {
		return $this->gift_message;
	}

	/**
	 * @return mixed
	 */
	public function getGiftType() {
		return $this->gift_type;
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
	public function getCurrency() {
		return $this->currency;
	}

	/**
	 * @return mixed
	 */
	public function getQtyPurchased() {
		return $this->qty_purchased;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setAmazonOrderItemId($value) {
		$this->amazon_order_item_id = $value;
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
	public function setGeneralId($value) {
		$this->general_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsIsbnGeneralId($value) {
		$this->is_isbn_general_id = $value;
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
	public function setGiftPrice($value) {
		$this->gift_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGiftMessage($value) {
		$this->gift_message = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGiftType($value) {
		$this->gift_type = $value;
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
	public function setCurrency($value) {
		$this->currency = $value;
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



}