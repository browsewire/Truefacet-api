<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DownloadableLinkPurchasedItem
 */
class DownloadableLinkPurchasedItem extends Model
{
    protected $table = 'downloadable_link_purchased_item';

    protected $primaryKey = 'item_id';

	public $timestamps = true;

    protected $fillable = [
        'purchased_id',
        'order_item_id',
        'product_id',
        'link_hash',
        'number_of_downloads_bought',
        'number_of_downloads_used',
        'link_id',
        'link_title',
        'is_shareable',
        'link_url',
        'link_file',
        'link_type',
        'status'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getPurchasedId() {
		return $this->purchased_id;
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
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getLinkHash() {
		return $this->link_hash;
	}

	/**
	 * @return mixed
	 */
	public function getNumberOfDownloadsBought() {
		return $this->number_of_downloads_bought;
	}

	/**
	 * @return mixed
	 */
	public function getNumberOfDownloadsUsed() {
		return $this->number_of_downloads_used;
	}

	/**
	 * @return mixed
	 */
	public function getLinkId() {
		return $this->link_id;
	}

	/**
	 * @return mixed
	 */
	public function getLinkTitle() {
		return $this->link_title;
	}

	/**
	 * @return mixed
	 */
	public function getIsShareable() {
		return $this->is_shareable;
	}

	/**
	 * @return mixed
	 */
	public function getLinkUrl() {
		return $this->link_url;
	}

	/**
	 * @return mixed
	 */
	public function getLinkFile() {
		return $this->link_file;
	}

	/**
	 * @return mixed
	 */
	public function getLinkType() {
		return $this->link_type;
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
	public function setPurchasedId($value) {
		$this->purchased_id = $value;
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
	public function setProductId($value) {
		$this->product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkHash($value) {
		$this->link_hash = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNumberOfDownloadsBought($value) {
		$this->number_of_downloads_bought = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNumberOfDownloadsUsed($value) {
		$this->number_of_downloads_used = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkId($value) {
		$this->link_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkTitle($value) {
		$this->link_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsShareable($value) {
		$this->is_shareable = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkUrl($value) {
		$this->link_url = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkFile($value) {
		$this->link_file = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkType($value) {
		$this->link_type = $value;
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