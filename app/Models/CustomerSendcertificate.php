<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerSendcertificate
 */
class CustomerSendcertificate extends Model
{
    protected $table = 'customer_sendcertificate';

    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'product_id',
        'seller_id',
        'customer_id',
        'item_name'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getOrderId() {
		return $this->order_id;
	}

	/**
	 * @return mixed
	 */
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getSellerId() {
		return $this->seller_id;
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
	public function getItemName() {
		return $this->item_name;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrderId($value) {
		$this->order_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductId($value) {
		$this->product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSellerId($value) {
		$this->seller_id = $value;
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
	public function setItemName($value) {
		$this->item_name = $value;
		return $this;
	}



}