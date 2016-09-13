<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproPlayListingProduct
 */
class M2eproPlayListingProduct extends Model
{
    protected $table = 'm2epro_play_listing_product';

    protected $primaryKey = 'listing_product_id';

	public $timestamps = false;

    protected $fillable = [
        'general_id',
        'general_id_type',
        'is_variation_product',
        'is_variation_matched',
        'play_listing_id',
        'link_info',
        'general_id_search_status',
        'general_id_search_suggest_data',
        'sku',
        'dispatch_to',
        'dispatch_from',
        'online_price_gbr',
        'online_price_euro',
        'online_shipping_price_gbr',
        'online_shipping_price_euro',
        'online_qty',
        'condition',
        'condition_note',
        'ignore_next_inventory_synch',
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
	public function getGeneralIdType() {
		return $this->general_id_type;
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
	public function getPlayListingId() {
		return $this->play_listing_id;
	}

	/**
	 * @return mixed
	 */
	public function getLinkInfo() {
		return $this->link_info;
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
	public function getDispatchTo() {
		return $this->dispatch_to;
	}

	/**
	 * @return mixed
	 */
	public function getDispatchFrom() {
		return $this->dispatch_from;
	}

	/**
	 * @return mixed
	 */
	public function getOnlinePriceGbr() {
		return $this->online_price_gbr;
	}

	/**
	 * @return mixed
	 */
	public function getOnlinePriceEuro() {
		return $this->online_price_euro;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineShippingPriceGbr() {
		return $this->online_shipping_price_gbr;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineShippingPriceEuro() {
		return $this->online_shipping_price_euro;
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
	public function setGeneralId($value) {
		$this->general_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGeneralIdType($value) {
		$this->general_id_type = $value;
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
	public function setPlayListingId($value) {
		$this->play_listing_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkInfo($value) {
		$this->link_info = $value;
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
	public function setDispatchTo($value) {
		$this->dispatch_to = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDispatchFrom($value) {
		$this->dispatch_from = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlinePriceGbr($value) {
		$this->online_price_gbr = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlinePriceEuro($value) {
		$this->online_price_euro = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineShippingPriceGbr($value) {
		$this->online_shipping_price_gbr = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineShippingPriceEuro($value) {
		$this->online_shipping_price_euro = $value;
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