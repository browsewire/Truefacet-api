<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproAmazonListingProduct
 */
class M2eproAmazonListingProduct extends Model
{
    protected $table = 'm2epro_amazon_listing_product';

    protected $primaryKey = 'listing_product_id';

	public $timestamps = false;

    protected $fillable = [
        'template_new_product_id',
        'is_variation_product',
        'is_variation_matched',
        'general_id',
        'general_id_search_status',
        'general_id_search_suggest_data',
        'worldwide_id',
        'sku',
        'online_price',
        'online_sale_price',
        'online_sale_price_start_date',
        'online_sale_price_end_date',
        'online_qty',
        'is_afn_channel',
        'is_isbn_general_id',
        'is_upc_worldwide_id',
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
	public function getWorldwideId() {
		return $this->worldwide_id;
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
	public function getOnlineSalePrice() {
		return $this->online_sale_price;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineSalePriceStartDate() {
		return $this->online_sale_price_start_date;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineSalePriceEndDate() {
		return $this->online_sale_price_end_date;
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
	public function getIsUpcWorldwideId() {
		return $this->is_upc_worldwide_id;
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
	public function setWorldwideId($value) {
		$this->worldwide_id = $value;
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
	public function setOnlineSalePrice($value) {
		$this->online_sale_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineSalePriceStartDate($value) {
		$this->online_sale_price_start_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineSalePriceEndDate($value) {
		$this->online_sale_price_end_date = $value;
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
	public function setIsUpcWorldwideId($value) {
		$this->is_upc_worldwide_id = $value;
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