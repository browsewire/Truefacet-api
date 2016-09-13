<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproPlayListing
 */
class M2eproPlayListing extends Model
{
    protected $table = 'm2epro_play_listing';

    protected $primaryKey = 'listing_id';

	public $timestamps = false;

    protected $fillable = [
        'template_selling_format_id',
        'template_synchronization_id',
        'sku_mode',
        'sku_custom_attribute',
        'generate_sku_mode',
        'general_id_mode',
        'general_id_custom_attribute',
        'search_by_magento_title_mode',
        'dispatch_to_mode',
        'dispatch_to_value',
        'dispatch_to_custom_attribute',
        'dispatch_from_mode',
        'dispatch_from_value',
        'shipping_price_gbr_mode',
        'shipping_price_gbr_value',
        'shipping_price_gbr_custom_attribute',
        'shipping_price_euro_mode',
        'shipping_price_euro_value',
        'shipping_price_euro_custom_attribute',
        'condition_mode',
        'condition_value',
        'condition_custom_attribute',
        'condition_note_mode',
        'condition_note_value',
        'condition_note_custom_attribute'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTemplateSellingFormatId() {
		return $this->template_selling_format_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateSynchronizationId() {
		return $this->template_synchronization_id;
	}

	/**
	 * @return mixed
	 */
	public function getSkuMode() {
		return $this->sku_mode;
	}

	/**
	 * @return mixed
	 */
	public function getSkuCustomAttribute() {
		return $this->sku_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getGenerateSkuMode() {
		return $this->generate_sku_mode;
	}

	/**
	 * @return mixed
	 */
	public function getGeneralIdMode() {
		return $this->general_id_mode;
	}

	/**
	 * @return mixed
	 */
	public function getGeneralIdCustomAttribute() {
		return $this->general_id_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getSearchByMagentoTitleMode() {
		return $this->search_by_magento_title_mode;
	}

	/**
	 * @return mixed
	 */
	public function getDispatchToMode() {
		return $this->dispatch_to_mode;
	}

	/**
	 * @return mixed
	 */
	public function getDispatchToValue() {
		return $this->dispatch_to_value;
	}

	/**
	 * @return mixed
	 */
	public function getDispatchToCustomAttribute() {
		return $this->dispatch_to_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getDispatchFromMode() {
		return $this->dispatch_from_mode;
	}

	/**
	 * @return mixed
	 */
	public function getDispatchFromValue() {
		return $this->dispatch_from_value;
	}

	/**
	 * @return mixed
	 */
	public function getShippingPriceGbrMode() {
		return $this->shipping_price_gbr_mode;
	}

	/**
	 * @return mixed
	 */
	public function getShippingPriceGbrValue() {
		return $this->shipping_price_gbr_value;
	}

	/**
	 * @return mixed
	 */
	public function getShippingPriceGbrCustomAttribute() {
		return $this->shipping_price_gbr_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getShippingPriceEuroMode() {
		return $this->shipping_price_euro_mode;
	}

	/**
	 * @return mixed
	 */
	public function getShippingPriceEuroValue() {
		return $this->shipping_price_euro_value;
	}

	/**
	 * @return mixed
	 */
	public function getShippingPriceEuroCustomAttribute() {
		return $this->shipping_price_euro_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getConditionMode() {
		return $this->condition_mode;
	}

	/**
	 * @return mixed
	 */
	public function getConditionValue() {
		return $this->condition_value;
	}

	/**
	 * @return mixed
	 */
	public function getConditionCustomAttribute() {
		return $this->condition_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getConditionNoteMode() {
		return $this->condition_note_mode;
	}

	/**
	 * @return mixed
	 */
	public function getConditionNoteValue() {
		return $this->condition_note_value;
	}

	/**
	 * @return mixed
	 */
	public function getConditionNoteCustomAttribute() {
		return $this->condition_note_custom_attribute;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateSellingFormatId($value) {
		$this->template_selling_format_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateSynchronizationId($value) {
		$this->template_synchronization_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSkuMode($value) {
		$this->sku_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSkuCustomAttribute($value) {
		$this->sku_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGenerateSkuMode($value) {
		$this->generate_sku_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGeneralIdMode($value) {
		$this->general_id_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGeneralIdCustomAttribute($value) {
		$this->general_id_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSearchByMagentoTitleMode($value) {
		$this->search_by_magento_title_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDispatchToMode($value) {
		$this->dispatch_to_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDispatchToValue($value) {
		$this->dispatch_to_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDispatchToCustomAttribute($value) {
		$this->dispatch_to_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDispatchFromMode($value) {
		$this->dispatch_from_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDispatchFromValue($value) {
		$this->dispatch_from_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingPriceGbrMode($value) {
		$this->shipping_price_gbr_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingPriceGbrValue($value) {
		$this->shipping_price_gbr_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingPriceGbrCustomAttribute($value) {
		$this->shipping_price_gbr_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingPriceEuroMode($value) {
		$this->shipping_price_euro_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingPriceEuroValue($value) {
		$this->shipping_price_euro_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingPriceEuroCustomAttribute($value) {
		$this->shipping_price_euro_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConditionMode($value) {
		$this->condition_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConditionValue($value) {
		$this->condition_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConditionCustomAttribute($value) {
		$this->condition_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConditionNoteMode($value) {
		$this->condition_note_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConditionNoteValue($value) {
		$this->condition_note_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConditionNoteCustomAttribute($value) {
		$this->condition_note_custom_attribute = $value;
		return $this;
	}



}