<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproBuyListing
 */
class M2eproBuyListing extends Model
{
    protected $table = 'm2epro_buy_listing';

    protected $primaryKey = 'listing_id';

	public $timestamps = false;

    protected $fillable = [
        'template_selling_format_id',
        'template_synchronization_id',
        'sku_custom_attribute',
        'generate_sku_mode',
        'general_id_mode',
        'general_id_custom_attribute',
        'search_by_magento_title_mode',
        'condition_mode',
        'condition_value',
        'condition_custom_attribute',
        'condition_note_mode',
        'condition_note_value',
        'condition_note_custom_attribute',
        'shipping_standard_mode',
        'shipping_standard_value',
        'shipping_standard_custom_attribute',
        'shipping_expedited_mode',
        'shipping_expedited_value',
        'shipping_expedited_custom_attribute',
        'shipping_one_day_mode',
        'shipping_one_day_value',
        'shipping_one_day_custom_attribute',
        'shipping_two_day_mode',
        'shipping_two_day_value',
        'shipping_two_day_custom_attribute',
        'sku_mode'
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
	 * @return mixed
	 */
	public function getShippingStandardMode() {
		return $this->shipping_standard_mode;
	}

	/**
	 * @return mixed
	 */
	public function getShippingStandardValue() {
		return $this->shipping_standard_value;
	}

	/**
	 * @return mixed
	 */
	public function getShippingStandardCustomAttribute() {
		return $this->shipping_standard_custom_attribute;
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
	public function getShippingExpeditedValue() {
		return $this->shipping_expedited_value;
	}

	/**
	 * @return mixed
	 */
	public function getShippingExpeditedCustomAttribute() {
		return $this->shipping_expedited_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getShippingOneDayMode() {
		return $this->shipping_one_day_mode;
	}

	/**
	 * @return mixed
	 */
	public function getShippingOneDayValue() {
		return $this->shipping_one_day_value;
	}

	/**
	 * @return mixed
	 */
	public function getShippingOneDayCustomAttribute() {
		return $this->shipping_one_day_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getShippingTwoDayMode() {
		return $this->shipping_two_day_mode;
	}

	/**
	 * @return mixed
	 */
	public function getShippingTwoDayValue() {
		return $this->shipping_two_day_value;
	}

	/**
	 * @return mixed
	 */
	public function getShippingTwoDayCustomAttribute() {
		return $this->shipping_two_day_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getSkuMode() {
		return $this->sku_mode;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingStandardMode($value) {
		$this->shipping_standard_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingStandardValue($value) {
		$this->shipping_standard_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingStandardCustomAttribute($value) {
		$this->shipping_standard_custom_attribute = $value;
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
	public function setShippingExpeditedValue($value) {
		$this->shipping_expedited_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingExpeditedCustomAttribute($value) {
		$this->shipping_expedited_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingOneDayMode($value) {
		$this->shipping_one_day_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingOneDayValue($value) {
		$this->shipping_one_day_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingOneDayCustomAttribute($value) {
		$this->shipping_one_day_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingTwoDayMode($value) {
		$this->shipping_two_day_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingTwoDayValue($value) {
		$this->shipping_two_day_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingTwoDayCustomAttribute($value) {
		$this->shipping_two_day_custom_attribute = $value;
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



}