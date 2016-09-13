<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproBuyListingProduct
 */
class M2eproBuyListingProduct extends Model
{
    protected $table = 'm2epro_buy_listing_product';

    protected $primaryKey = 'listing_product_id';

	public $timestamps = false;

    protected $fillable = [
        'template_new_product_id',
        'is_variation_product',
        'is_variation_matched',
        'general_id',
        'general_id_search_status',
        'general_id_search_suggest_data',
        'sku',
        'online_price',
        'online_qty',
        'condition',
        'condition_note',
        'shipping_standard_rate',
        'shipping_expedited_mode',
        'shipping_expedited_rate',
        'ignore_next_inventory_synch',
        'start_date',
        'end_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTemplateNewProductId() {
		return $this->template_new_product_id;
	}

	/**
	 * @return mixed
	 */
	public function getIsVariationProduct() {
		return $this->is_variation_product;
	}

	/**
	 * @return mixed
	 */
	public function getIsVariationMatched() {
		return $this->is_variation_matched;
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
	public function getGeneralIdSearchStatus() {
		return $this->general_id_search_status;
	}

	/**
	 * @return mixed
	 */
	public function getGeneralIdSearchSuggestData() {
		return $this->general_id_search_suggest_data;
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
	public function getIgnoreNextInventorySynch() {
		return $this->ignore_next_inventory_synch;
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
	public function setTemplateNewProductId($value) {
		$this->template_new_product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsVariationProduct($value) {
		$this->is_variation_product = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsVariationMatched($value) {
		$this->is_variation_matched = $value;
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
	public function setGeneralIdSearchStatus($value) {
		$this->general_id_search_status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGeneralIdSearchSuggestData($value) {
		$this->general_id_search_suggest_data = $value;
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
	public function setIgnoreNextInventorySynch($value) {
		$this->ignore_next_inventory_synch = $value;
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