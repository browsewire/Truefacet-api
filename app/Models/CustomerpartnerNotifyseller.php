<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerpartnerNotifyseller
 */
class CustomerpartnerNotifyseller extends Model
{
    protected $table = 'customerpartner_notifyseller';

    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'product_id',
        'seller_id',
        'tracking_no',
        'shipping_label_img',
        'carrier_name',
        'printlabel_url'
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
	public function getTrackingNo() {
		return $this->tracking_no;
	}

	/**
	 * @return mixed
	 */
	public function getShippingLabelImg() {
		return $this->shipping_label_img;
	}

	/**
	 * @return mixed
	 */
	public function getCarrierName() {
		return $this->carrier_name;
	}

	/**
	 * @return mixed
	 */
	public function getPrintlabelUrl() {
		return $this->printlabel_url;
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
	public function setTrackingNo($value) {
		$this->tracking_no = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingLabelImg($value) {
		$this->shipping_label_img = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCarrierName($value) {
		$this->carrier_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPrintlabelUrl($value) {
		$this->printlabel_url = $value;
		return $this;
	}



}