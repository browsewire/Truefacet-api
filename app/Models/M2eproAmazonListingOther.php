<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproAmazonListingOther
 */
class M2eproAmazonListingOther extends Model
{
    protected $table = 'm2epro_amazon_listing_other';

    protected $primaryKey = 'listing_other_id';

	public $timestamps = false;

    protected $fillable = [
        'general_id',
        'sku',
        'title',
        'online_price',
        'online_qty',
        'is_afn_channel',
        'is_isbn_general_id',
        'start_date',
        'end_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getGeneralId() {
		return $this->general_id;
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
	public function getOnlinePrice() {
		return $this->online_price;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineQty() {
		return $this->online_qty;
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
	public function getIsIsbnGeneralId() {
		return $this->is_isbn_general_id;
	}

	/**
	 * @return mixed
	 */
	public function getStartDate() {
		return $this->start_date;
	}

	/**
	 * @return mixed
	 */
	public function getEndDate() {
		return $this->end_date;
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
	public function setOnlinePrice($value) {
		$this->online_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineQty($value) {
		$this->online_qty = $value;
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
	public function setIsIsbnGeneralId($value) {
		$this->is_isbn_general_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStartDate($value) {
		$this->start_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEndDate($value) {
		$this->end_date = $value;
		return $this;
	}



}