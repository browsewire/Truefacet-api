<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproPlayOrderItem
 */
class M2eproPlayOrderItem extends Model
{
    protected $table = 'm2epro_play_order_item';

    protected $primaryKey = 'order_item_id';

	public $timestamps = false;

    protected $fillable = [
        'play_order_item_id',
        'listing_id',
        'sku',
        'title',
        'price',
        'qty',
        'currency',
        'fee',
        'exchange_rate',
        'proceed'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getPlayOrderItemId() {
		return $this->play_order_item_id;
	}

	/**
	 * @return mixed
	 */
	public function getListingId() {
		return $this->listing_id;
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
	public function getTitle() {
		return $this->title;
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
	public function getQty() {
		return $this->qty;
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
	public function getFee() {
		return $this->fee;
	}

	/**
	 * @return mixed
	 */
	public function getExchangeRate() {
		return $this->exchange_rate;
	}

	/**
	 * @return mixed
	 */
	public function getProceed() {
		return $this->proceed;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setPlayOrderItemId($value) {
		$this->play_order_item_id = $value;
		return $this;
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
	public function setSku($value) {
		$this->sku = $value;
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
	public function setPrice($value) {
		$this->price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQty($value) {
		$this->qty = $value;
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
	public function setFee($value) {
		$this->fee = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExchangeRate($value) {
		$this->exchange_rate = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProceed($value) {
		$this->proceed = $value;
		return $this;
	}



}