<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproBuyTemplateNewProductCore
 */
class M2eproBuyTemplateNewProductCore extends Model
{
    protected $table = 'm2epro_buy_template_new_product_core';

    protected $primaryKey = 'template_new_product_id';

	public $timestamps = false;

    protected $fillable = [
        'seller_sku_custom_attribute',
        'gtin_mode',
        'gtin_custom_attribute',
        'isbn_mode',
        'isbn_custom_attribute',
        'asin_mode',
        'asin_custom_attribute',
        'mfg_name_template',
        'mfg_part_number_mode',
        'mfg_part_number_custom_value',
        'mfg_part_number_custom_attribute',
        'product_set_id_mode',
        'product_set_id_custom_value',
        'product_set_id_custom_attribute',
        'title_mode',
        'title_template',
        'description_mode',
        'description_template',
        'main_image_mode',
        'main_image_attribute',
        'additional_images_mode',
        'additional_images_attribute',
        'additional_images_limit',
        'keywords_mode',
        'keywords_custom_value',
        'keywords_custom_attribute',
        'features_mode',
        'features_template',
        'weight_mode',
        'weight_custom_value',
        'weight_custom_attribute',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getSellerSkuCustomAttribute() {
		return $this->seller_sku_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getGtinMode() {
		return $this->gtin_mode;
	}

	/**
	 * @return mixed
	 */
	public function getGtinCustomAttribute() {
		return $this->gtin_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getIsbnMode() {
		return $this->isbn_mode;
	}

	/**
	 * @return mixed
	 */
	public function getIsbnCustomAttribute() {
		return $this->isbn_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getAsinMode() {
		return $this->asin_mode;
	}

	/**
	 * @return mixed
	 */
	public function getAsinCustomAttribute() {
		return $this->asin_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getMfgNameTemplate() {
		return $this->mfg_name_template;
	}

	/**
	 * @return mixed
	 */
	public function getMfgPartNumberMode() {
		return $this->mfg_part_number_mode;
	}

	/**
	 * @return mixed
	 */
	public function getMfgPartNumberCustomValue() {
		return $this->mfg_part_number_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getMfgPartNumberCustomAttribute() {
		return $this->mfg_part_number_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getProductSetIdMode() {
		return $this->product_set_id_mode;
	}

	/**
	 * @return mixed
	 */
	public function getProductSetIdCustomValue() {
		return $this->product_set_id_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getProductSetIdCustomAttribute() {
		return $this->product_set_id_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getTitleMode() {
		return $this->title_mode;
	}

	/**
	 * @return mixed
	 */
	public function getTitleTemplate() {
		return $this->title_template;
	}

	/**
	 * @return mixed
	 */
	public function getDescriptionMode() {
		return $this->description_mode;
	}

	/**
	 * @return mixed
	 */
	public function getDescriptionTemplate() {
		return $this->description_template;
	}

	/**
	 * @return mixed
	 */
	public function getMainImageMode() {
		return $this->main_image_mode;
	}

	/**
	 * @return mixed
	 */
	public function getMainImageAttribute() {
		return $this->main_image_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getAdditionalImagesMode() {
		return $this->additional_images_mode;
	}

	/**
	 * @return mixed
	 */
	public function getAdditionalImagesAttribute() {
		return $this->additional_images_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getAdditionalImagesLimit() {
		return $this->additional_images_limit;
	}

	/**
	 * @return mixed
	 */
	public function getKeywordsMode() {
		return $this->keywords_mode;
	}

	/**
	 * @return mixed
	 */
	public function getKeywordsCustomValue() {
		return $this->keywords_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getKeywordsCustomAttribute() {
		return $this->keywords_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getFeaturesMode() {
		return $this->features_mode;
	}

	/**
	 * @return mixed
	 */
	public function getFeaturesTemplate() {
		return $this->features_template;
	}

	/**
	 * @return mixed
	 */
	public function getWeightMode() {
		return $this->weight_mode;
	}

	/**
	 * @return mixed
	 */
	public function getWeightCustomValue() {
		return $this->weight_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getWeightCustomAttribute() {
		return $this->weight_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateDate() {
		return $this->update_date;
	}

	/**
	 * @return mixed
	 */
	public function getCreateDate() {
		return $this->create_date;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setSellerSkuCustomAttribute($value) {
		$this->seller_sku_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGtinMode($value) {
		$this->gtin_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGtinCustomAttribute($value) {
		$this->gtin_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsbnMode($value) {
		$this->isbn_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsbnCustomAttribute($value) {
		$this->isbn_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAsinMode($value) {
		$this->asin_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAsinCustomAttribute($value) {
		$this->asin_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMfgNameTemplate($value) {
		$this->mfg_name_template = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMfgPartNumberMode($value) {
		$this->mfg_part_number_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMfgPartNumberCustomValue($value) {
		$this->mfg_part_number_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMfgPartNumberCustomAttribute($value) {
		$this->mfg_part_number_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductSetIdMode($value) {
		$this->product_set_id_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductSetIdCustomValue($value) {
		$this->product_set_id_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductSetIdCustomAttribute($value) {
		$this->product_set_id_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTitleMode($value) {
		$this->title_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTitleTemplate($value) {
		$this->title_template = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDescriptionMode($value) {
		$this->description_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDescriptionTemplate($value) {
		$this->description_template = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMainImageMode($value) {
		$this->main_image_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMainImageAttribute($value) {
		$this->main_image_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdditionalImagesMode($value) {
		$this->additional_images_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdditionalImagesAttribute($value) {
		$this->additional_images_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdditionalImagesLimit($value) {
		$this->additional_images_limit = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setKeywordsMode($value) {
		$this->keywords_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setKeywordsCustomValue($value) {
		$this->keywords_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setKeywordsCustomAttribute($value) {
		$this->keywords_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFeaturesMode($value) {
		$this->features_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFeaturesTemplate($value) {
		$this->features_template = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeightMode($value) {
		$this->weight_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeightCustomValue($value) {
		$this->weight_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeightCustomAttribute($value) {
		$this->weight_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateDate($value) {
		$this->update_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreateDate($value) {
		$this->create_date = $value;
		return $this;
	}



}