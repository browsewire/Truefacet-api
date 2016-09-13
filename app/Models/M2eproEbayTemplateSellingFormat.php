<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayTemplateSellingFormat
 */
class M2eproEbayTemplateSellingFormat extends Model
{
    protected $table = 'm2epro_ebay_template_selling_format';

    protected $primaryKey = 'template_selling_format_id';

	public $timestamps = false;

    protected $fillable = [
        'is_custom_template',
        'listing_type',
        'listing_type_attribute',
        'listing_is_private',
        'duration_mode',
        'duration_attribute',
        'out_of_stock_control',
        'qty_mode',
        'qty_custom_value',
        'qty_custom_attribute',
        'qty_percentage',
        'qty_max_posted_value_mode',
        'qty_max_posted_value',
        'vat_percent',
        'tax_table_mode',
        'tax_category_mode',
        'tax_category_value',
        'tax_category_attribute',
        'price_increase_vat_percent',
        'price_variation_mode',
        'start_price_mode',
        'start_price_coefficient',
        'start_price_custom_attribute',
        'reserve_price_mode',
        'reserve_price_coefficient',
        'reserve_price_custom_attribute',
        'buyitnow_price_mode',
        'buyitnow_price_coefficient',
        'buyitnow_price_custom_attribute',
        'price_discount_stp_mode',
        'price_discount_stp_attribute',
        'price_discount_stp_type',
        'price_discount_map_mode',
        'price_discount_map_attribute',
        'price_discount_map_exposure_type',
        'best_offer_mode',
        'best_offer_accept_mode',
        'best_offer_accept_value',
        'best_offer_accept_attribute',
        'best_offer_reject_mode',
        'best_offer_reject_value',
        'best_offer_reject_attribute',
        'charity',
        'ignore_variations'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getIsCustomTemplate() {
		return $this->is_custom_template;
	}

	/**
	 * @return mixed
	 */
	public function getListingType() {
		return $this->listing_type;
	}

	/**
	 * @return mixed
	 */
	public function getListingTypeAttribute() {
		return $this->listing_type_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getListingIsPrivate() {
		return $this->listing_is_private;
	}

	/**
	 * @return mixed
	 */
	public function getDurationMode() {
		return $this->duration_mode;
	}

	/**
	 * @return mixed
	 */
	public function getDurationAttribute() {
		return $this->duration_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getOutOfStockControl() {
		return $this->out_of_stock_control;
	}

	/**
	 * @return mixed
	 */
	public function getQtyMode() {
		return $this->qty_mode;
	}

	/**
	 * @return mixed
	 */
	public function getQtyCustomValue() {
		return $this->qty_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getQtyCustomAttribute() {
		return $this->qty_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getQtyPercentage() {
		return $this->qty_percentage;
	}

	/**
	 * @return mixed
	 */
	public function getQtyMaxPostedValueMode() {
		return $this->qty_max_posted_value_mode;
	}

	/**
	 * @return mixed
	 */
	public function getQtyMaxPostedValue() {
		return $this->qty_max_posted_value;
	}

	/**
	 * @return mixed
	 */
	public function getVatPercent() {
		return $this->vat_percent;
	}

	/**
	 * @return mixed
	 */
	public function getTaxTableMode() {
		return $this->tax_table_mode;
	}

	/**
	 * @return mixed
	 */
	public function getTaxCategoryMode() {
		return $this->tax_category_mode;
	}

	/**
	 * @return mixed
	 */
	public function getTaxCategoryValue() {
		return $this->tax_category_value;
	}

	/**
	 * @return mixed
	 */
	public function getTaxCategoryAttribute() {
		return $this->tax_category_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getPriceIncreaseVatPercent() {
		return $this->price_increase_vat_percent;
	}

	/**
	 * @return mixed
	 */
	public function getPriceVariationMode() {
		return $this->price_variation_mode;
	}

	/**
	 * @return mixed
	 */
	public function getStartPriceMode() {
		return $this->start_price_mode;
	}

	/**
	 * @return mixed
	 */
	public function getStartPriceCoefficient() {
		return $this->start_price_coefficient;
	}

	/**
	 * @return mixed
	 */
	public function getStartPriceCustomAttribute() {
		return $this->start_price_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getReservePriceMode() {
		return $this->reserve_price_mode;
	}

	/**
	 * @return mixed
	 */
	public function getReservePriceCoefficient() {
		return $this->reserve_price_coefficient;
	}

	/**
	 * @return mixed
	 */
	public function getReservePriceCustomAttribute() {
		return $this->reserve_price_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getBuyitnowPriceMode() {
		return $this->buyitnow_price_mode;
	}

	/**
	 * @return mixed
	 */
	public function getBuyitnowPriceCoefficient() {
		return $this->buyitnow_price_coefficient;
	}

	/**
	 * @return mixed
	 */
	public function getBuyitnowPriceCustomAttribute() {
		return $this->buyitnow_price_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getPriceDiscountStpMode() {
		return $this->price_discount_stp_mode;
	}

	/**
	 * @return mixed
	 */
	public function getPriceDiscountStpAttribute() {
		return $this->price_discount_stp_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getPriceDiscountStpType() {
		return $this->price_discount_stp_type;
	}

	/**
	 * @return mixed
	 */
	public function getPriceDiscountMapMode() {
		return $this->price_discount_map_mode;
	}

	/**
	 * @return mixed
	 */
	public function getPriceDiscountMapAttribute() {
		return $this->price_discount_map_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getPriceDiscountMapExposureType() {
		return $this->price_discount_map_exposure_type;
	}

	/**
	 * @return mixed
	 */
	public function getBestOfferMode() {
		return $this->best_offer_mode;
	}

	/**
	 * @return mixed
	 */
	public function getBestOfferAcceptMode() {
		return $this->best_offer_accept_mode;
	}

	/**
	 * @return mixed
	 */
	public function getBestOfferAcceptValue() {
		return $this->best_offer_accept_value;
	}

	/**
	 * @return mixed
	 */
	public function getBestOfferAcceptAttribute() {
		return $this->best_offer_accept_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getBestOfferRejectMode() {
		return $this->best_offer_reject_mode;
	}

	/**
	 * @return mixed
	 */
	public function getBestOfferRejectValue() {
		return $this->best_offer_reject_value;
	}

	/**
	 * @return mixed
	 */
	public function getBestOfferRejectAttribute() {
		return $this->best_offer_reject_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getCharity() {
		return $this->charity;
	}

	/**
	 * @return mixed
	 */
	public function getIgnoreVariations() {
		return $this->ignore_variations;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsCustomTemplate($value) {
		$this->is_custom_template = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setListingType($value) {
		$this->listing_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setListingTypeAttribute($value) {
		$this->listing_type_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setListingIsPrivate($value) {
		$this->listing_is_private = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDurationMode($value) {
		$this->duration_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDurationAttribute($value) {
		$this->duration_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOutOfStockControl($value) {
		$this->out_of_stock_control = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyMode($value) {
		$this->qty_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyCustomValue($value) {
		$this->qty_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyCustomAttribute($value) {
		$this->qty_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyPercentage($value) {
		$this->qty_percentage = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyMaxPostedValueMode($value) {
		$this->qty_max_posted_value_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyMaxPostedValue($value) {
		$this->qty_max_posted_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVatPercent($value) {
		$this->vat_percent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxTableMode($value) {
		$this->tax_table_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxCategoryMode($value) {
		$this->tax_category_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxCategoryValue($value) {
		$this->tax_category_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxCategoryAttribute($value) {
		$this->tax_category_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceIncreaseVatPercent($value) {
		$this->price_increase_vat_percent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceVariationMode($value) {
		$this->price_variation_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStartPriceMode($value) {
		$this->start_price_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStartPriceCoefficient($value) {
		$this->start_price_coefficient = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStartPriceCustomAttribute($value) {
		$this->start_price_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReservePriceMode($value) {
		$this->reserve_price_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReservePriceCoefficient($value) {
		$this->reserve_price_coefficient = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReservePriceCustomAttribute($value) {
		$this->reserve_price_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBuyitnowPriceMode($value) {
		$this->buyitnow_price_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBuyitnowPriceCoefficient($value) {
		$this->buyitnow_price_coefficient = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBuyitnowPriceCustomAttribute($value) {
		$this->buyitnow_price_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceDiscountStpMode($value) {
		$this->price_discount_stp_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceDiscountStpAttribute($value) {
		$this->price_discount_stp_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceDiscountStpType($value) {
		$this->price_discount_stp_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceDiscountMapMode($value) {
		$this->price_discount_map_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceDiscountMapAttribute($value) {
		$this->price_discount_map_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceDiscountMapExposureType($value) {
		$this->price_discount_map_exposure_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBestOfferMode($value) {
		$this->best_offer_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBestOfferAcceptMode($value) {
		$this->best_offer_accept_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBestOfferAcceptValue($value) {
		$this->best_offer_accept_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBestOfferAcceptAttribute($value) {
		$this->best_offer_accept_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBestOfferRejectMode($value) {
		$this->best_offer_reject_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBestOfferRejectValue($value) {
		$this->best_offer_reject_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBestOfferRejectAttribute($value) {
		$this->best_offer_reject_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCharity($value) {
		$this->charity = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIgnoreVariations($value) {
		$this->ignore_variations = $value;
		return $this;
	}



}