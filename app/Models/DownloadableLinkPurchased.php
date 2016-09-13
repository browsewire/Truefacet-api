<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DownloadableLinkPurchased
 */
class DownloadableLinkPurchased extends Model
{
    protected $table = 'downloadable_link_purchased';

    protected $primaryKey = 'purchased_id';

	public $timestamps = true;

    protected $fillable = [
        'order_id',
        'order_increment_id',
        'order_item_id',
        'customer_id',
        'product_name',
        'product_sku',
        'link_section_title'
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
	public function getOrderIncrementId() {
		return $this->order_increment_id;
	}

	/**
	 * @return mixed
	 */
	public function getOrderItemId() {
		return $this->order_item_id;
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
	public function getProductName() {
		return $this->product_name;
	}

	/**
	 * @return mixed
	 */
	public function getProductSku() {
		return $this->product_sku;
	}

	/**
	 * @return mixed
	 */
	public function getLinkSectionTitle() {
		return $this->link_section_title;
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
	public function setOrderIncrementId($value) {
		$this->order_increment_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrderItemId($value) {
		$this->order_item_id = $value;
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
	public function setProductName($value) {
		$this->product_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductSku($value) {
		$this->product_sku = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkSectionTitle($value) {
		$this->link_section_title = $value;
		return $this;
	}



}