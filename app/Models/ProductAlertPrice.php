<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductAlertPrice
 */
class ProductAlertPrice extends Model
{
    protected $table = 'product_alert_price';

    protected $primaryKey = 'alert_price_id';

	public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'product_id',
        'price',
        'website_id',
        'add_date',
        'last_send_date',
        'send_count',
        'status'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCustomerId() {
		return $this->customer_id;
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
	public function getPrice() {
		return $this->price;
	}

	/**
	 * @return mixed
	 */
	public function getWebsiteId() {
		return $this->website_id;
	}

	/**
	 * @return mixed
	 */
	public function getAddDate() {
		return $this->add_date;
	}

	/**
	 * @return mixed
	 */
	public function getLastSendDate() {
		return $this->last_send_date;
	}

	/**
	 * @return mixed
	 */
	public function getSendCount() {
		return $this->send_count;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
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
	public function setProductId($value) {
		$this->product_id = $value;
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
	public function setWebsiteId($value) {
		$this->website_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAddDate($value) {
		$this->add_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLastSendDate($value) {
		$this->last_send_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSendCount($value) {
		$this->send_count = $value;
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



}