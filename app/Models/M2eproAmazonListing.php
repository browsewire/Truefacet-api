<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproAmazonListing
 */
class M2eproAmazonListing extends Model
{
    protected $table = 'm2epro_amazon_listing';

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
        'worldwide_id_mode',
        'worldwide_id_custom_attribute',
        'search_by_magento_title_mode',
        'condition_mode',
        'condition_value',
        'condition_custom_attribute',
        'condition_note_mode',
        'condition_note_value',
        'condition_note_custom_attribute',
        'handling_time_mode',
        'handling_time_value',
        'handling_time_custom_attribute',
        'restock_date_mode',
        'restock_date_value',
        'restock_date_custom_attribute'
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
	public function getWorldwideIdMode() {
		return $this->worldwide_id_mode;
	}

	/**
	 * @return mixed
	 */
	public function getWorldwideIdCustomAttribute() {
		return $this->worldwide_id_custom_attribute;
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
	public function getHandlingTimeMode() {
		return $this->handling_time_mode;
	}

	/**
	 * @return mixed
	 */
	public function getHandlingTimeValue() {
		return $this->handling_time_value;
	}

	/**
	 * @return mixed
	 */
	public function getHandlingTimeCustomAttribute() {
		return $this->handling_time_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getRestockDateMode() {
		return $this->restock_date_mode;
	}

	/**
	 * @return mixed
	 */
	public function getRestockDateValue() {
		return $this->restock_date_value;
	}

	/**
	 * @return mixed
	 */
	public function getRestockDateCustomAttribute() {
		return $this->restock_date_custom_attribute;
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
	public function setWorldwideIdMode($value) {
		$this->worldwide_id_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWorldwideIdCustomAttribute($value) {
		$this->worldwide_id_custom_attribute = $value;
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
	public function setHandlingTimeMode($value) {
		$this->handling_time_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHandlingTimeValue($value) {
		$this->handling_time_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHandlingTimeCustomAttribute($value) {
		$this->handling_time_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRestockDateMode($value) {
		$this->restock_date_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRestockDateValue($value) {
		$this->restock_date_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRestockDateCustomAttribute($value) {
		$this->restock_date_custom_attribute = $value;
		return $this;
	}



}