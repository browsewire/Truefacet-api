<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproPlayOrder
 */
class M2eproPlayOrder extends Model
{
    protected $table = 'm2epro_play_order';

    protected $primaryKey = 'order_id';

	public $timestamps = false;

    protected $fillable = [
        'play_order_id',
        'buyer_name',
        'buyer_email',
        'status',
        'shipping_status',
        'shipping_address',
        'shipping_price',
        'paid_amount',
        'currency',
        'purchase_create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getPlayOrderId() {
		return $this->play_order_id;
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
	public function getStatus() {
		return $this->status;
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
	public function getCurrency() {
		return $this->currency;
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
	public function setPlayOrderId($value) {
		$this->play_order_id = $value;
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
	public function setStatus($value) {
		$this->status = $value;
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
	public function setCurrency($value) {
		$this->currency = $value;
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