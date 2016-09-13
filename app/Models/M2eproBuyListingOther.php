<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproBuyListingOther
 */
class M2eproBuyListingOther extends Model
{
    protected $table = 'm2epro_buy_listing_other';

    protected $primaryKey = 'listing_other_id';

	public $timestamps = false;

    protected $fillable = [
        'general_id',
        'sku',
        'title',
        'online_price',
        'online_qty',
        'condition',
        'condition_note',
        'shipping_standard_rate',
        'shipping_expedited_mode',
        'shipping_expedited_rate',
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
	public function getCondition() {
		return $this->condition;
	}

	/**
	 * @return mixed
	 */
	public function getConditionNote() {
		return $this->condition_note;
	}

	/**
	 * @return mixed
	 */
	public function getShippingStandardRate() {
		return $this->shipping_standard_rate;
	}

	/**
	 * @return mixed
	 */
	public function getShippingExpeditedMode() {
		return $this->shipping_expedited_mode;
	}

	/**
	 * @return mixed
	 */
	public function getShippingExpeditedRate() {
		return $this->shipping_expedited_rate;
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
	public function setCondition($value) {
		$this->condition = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConditionNote($value) {
		$this->condition_note = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingStandardRate($value) {
		$this->shipping_standard_rate = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingExpeditedMode($value) {
		$this->shipping_expedited_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingExpeditedRate($value) {
		$this->shipping_expedited_rate = $value;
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