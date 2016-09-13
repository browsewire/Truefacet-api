<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproAmazonTemplateNewProductDescription
 */
class M2eproAmazonTemplateNewProductDescription extends Model
{
    protected $table = 'm2epro_amazon_template_new_product_description';

    protected $primaryKey = 'template_new_product_id';

	public $timestamps = false;

    protected $fillable = [
        'title_mode',
        'title_template',
        'brand_mode',
        'brand_template',
        'manufacturer_mode',
        'manufacturer_template',
        'manufacturer_part_number_mode',
        'manufacturer_part_number_custom_value',
        'manufacturer_part_number_custom_attribute',
        'package_weight_mode',
        'package_weight_custom_value',
        'package_weight_custom_attribute',
        'shipping_weight_mode',
        'shipping_weight_custom_value',
        'shipping_weight_custom_attribute',
        'shipping_weight_unit_of_measure_mode',
        'shipping_weight_unit_of_measure_custom_value',
        'shipping_weight_unit_of_measure_custom_attribute',
        'package_weight_unit_of_measure_mode',
        'package_weight_unit_of_measure_custom_value',
        'package_weight_unit_of_measure_custom_attribute',
        'target_audience_mode',
        'target_audience_custom_value',
        'target_audience_custom_attribute',
        'search_terms_mode',
        'search_terms',
        'bullet_points_mode',
        'bullet_points',
        'description_mode',
        'description_template',
        'image_main_mode',
        'image_main_attribute',
        'gallery_images_mode',
        'gallery_images_limit',
        'gallery_images_attribute',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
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
	public function getBrandMode() {
		return $this->brand_mode;
	}

	/**
	 * @return mixed
	 */
	public function getBrandTemplate() {
		return $this->brand_template;
	}

	/**
	 * @return mixed
	 */
	public function getManufacturerMode() {
		return $this->manufacturer_mode;
	}

	/**
	 * @return mixed
	 */
	public function getManufacturerTemplate() {
		return $this->manufacturer_template;
	}

	/**
	 * @return mixed
	 */
	public function getManufacturerPartNumberMode() {
		return $this->manufacturer_part_number_mode;
	}

	/**
	 * @return mixed
	 */
	public function getManufacturerPartNumberCustomValue() {
		return $this->manufacturer_part_number_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getManufacturerPartNumberCustomAttribute() {
		return $this->manufacturer_part_number_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getPackageWeightMode() {
		return $this->package_weight_mode;
	}

	/**
	 * @return mixed
	 */
	public function getPackageWeightCustomValue() {
		return $this->package_weight_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getPackageWeightCustomAttribute() {
		return $this->package_weight_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getShippingWeightMode() {
		return $this->shipping_weight_mode;
	}

	/**
	 * @return mixed
	 */
	public function getShippingWeightCustomValue() {
		return $this->shipping_weight_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getShippingWeightCustomAttribute() {
		return $this->shipping_weight_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getShippingWeightUnitOfMeasureMode() {
		return $this->shipping_weight_unit_of_measure_mode;
	}

	/**
	 * @return mixed
	 */
	public function getShippingWeightUnitOfMeasureCustomValue() {
		return $this->shipping_weight_unit_of_measure_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getShippingWeightUnitOfMeasureCustomAttribute() {
		return $this->shipping_weight_unit_of_measure_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getPackageWeightUnitOfMeasureMode() {
		return $this->package_weight_unit_of_measure_mode;
	}

	/**
	 * @return mixed
	 */
	public function getPackageWeightUnitOfMeasureCustomValue() {
		return $this->package_weight_unit_of_measure_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getPackageWeightUnitOfMeasureCustomAttribute() {
		return $this->package_weight_unit_of_measure_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getTargetAudienceMode() {
		return $this->target_audience_mode;
	}

	/**
	 * @return mixed
	 */
	public function getTargetAudienceCustomValue() {
		return $this->target_audience_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getTargetAudienceCustomAttribute() {
		return $this->target_audience_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getSearchTermsMode() {
		return $this->search_terms_mode;
	}

	/**
	 * @return mixed
	 */
	public function getSearchTerms() {
		return $this->search_terms;
	}

	/**
	 * @return mixed
	 */
	public function getBulletPointsMode() {
		return $this->bullet_points_mode;
	}

	/**
	 * @return mixed
	 */
	public function getBulletPoints() {
		return $this->bullet_points;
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
	public function getImageMainMode() {
		return $this->image_main_mode;
	}

	/**
	 * @return mixed
	 */
	public function getImageMainAttribute() {
		return $this->image_main_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getGalleryImagesMode() {
		return $this->gallery_images_mode;
	}

	/**
	 * @return mixed
	 */
	public function getGalleryImagesLimit() {
		return $this->gallery_images_limit;
	}

	/**
	 * @return mixed
	 */
	public function getGalleryImagesAttribute() {
		return $this->gallery_images_attribute;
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
	public function setBrandMode($value) {
		$this->brand_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrandTemplate($value) {
		$this->brand_template = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setManufacturerMode($value) {
		$this->manufacturer_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setManufacturerTemplate($value) {
		$this->manufacturer_template = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setManufacturerPartNumberMode($value) {
		$this->manufacturer_part_number_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setManufacturerPartNumberCustomValue($value) {
		$this->manufacturer_part_number_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setManufacturerPartNumberCustomAttribute($value) {
		$this->manufacturer_part_number_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPackageWeightMode($value) {
		$this->package_weight_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPackageWeightCustomValue($value) {
		$this->package_weight_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPackageWeightCustomAttribute($value) {
		$this->package_weight_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingWeightMode($value) {
		$this->shipping_weight_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingWeightCustomValue($value) {
		$this->shipping_weight_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingWeightCustomAttribute($value) {
		$this->shipping_weight_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingWeightUnitOfMeasureMode($value) {
		$this->shipping_weight_unit_of_measure_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingWeightUnitOfMeasureCustomValue($value) {
		$this->shipping_weight_unit_of_measure_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingWeightUnitOfMeasureCustomAttribute($value) {
		$this->shipping_weight_unit_of_measure_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPackageWeightUnitOfMeasureMode($value) {
		$this->package_weight_unit_of_measure_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPackageWeightUnitOfMeasureCustomValue($value) {
		$this->package_weight_unit_of_measure_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPackageWeightUnitOfMeasureCustomAttribute($value) {
		$this->package_weight_unit_of_measure_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTargetAudienceMode($value) {
		$this->target_audience_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTargetAudienceCustomValue($value) {
		$this->target_audience_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTargetAudienceCustomAttribute($value) {
		$this->target_audience_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSearchTermsMode($value) {
		$this->search_terms_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSearchTerms($value) {
		$this->search_terms = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBulletPointsMode($value) {
		$this->bullet_points_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBulletPoints($value) {
		$this->bullet_points = $value;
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
	public function setImageMainMode($value) {
		$this->image_main_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setImageMainAttribute($value) {
		$this->image_main_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGalleryImagesMode($value) {
		$this->gallery_images_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGalleryImagesLimit($value) {
		$this->gallery_images_limit = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGalleryImagesAttribute($value) {
		$this->gallery_images_attribute = $value;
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