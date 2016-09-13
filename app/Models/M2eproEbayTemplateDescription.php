<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayTemplateDescription
 */
class M2eproEbayTemplateDescription extends Model
{
    protected $table = 'm2epro_ebay_template_description';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'is_custom_template',
        'title_mode',
        'title_template',
        'subtitle_mode',
        'subtitle_template',
        'description_mode',
        'description_template',
        'condition_mode',
        'condition_value',
        'condition_attribute',
        'condition_note_mode',
        'condition_note_template',
        'product_details',
        'cut_long_titles',
        'hit_counter',
        'editor_type',
        'enhancement',
        'gallery_type',
        'image_main_mode',
        'image_main_attribute',
        'gallery_images_mode',
        'gallery_images_limit',
        'gallery_images_attribute',
        'default_image_url',
        'variation_configurable_images',
        'use_supersize_images',
        'watermark_mode',
        'watermark_image',
        'watermark_settings',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @return mixed
	 */
	public function getIsCustomTemplate() {
		return $this->is_custom_template;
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
	public function getSubtitleMode() {
		return $this->subtitle_mode;
	}

	/**
	 * @return mixed
	 */
	public function getSubtitleTemplate() {
		return $this->subtitle_template;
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
	public function getConditionAttribute() {
		return $this->condition_attribute;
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
	public function getConditionNoteTemplate() {
		return $this->condition_note_template;
	}

	/**
	 * @return mixed
	 */
	public function getProductDetails() {
		return $this->product_details;
	}

	/**
	 * @return mixed
	 */
	public function getCutLongTitles() {
		return $this->cut_long_titles;
	}

	/**
	 * @return mixed
	 */
	public function getHitCounter() {
		return $this->hit_counter;
	}

	/**
	 * @return mixed
	 */
	public function getEditorType() {
		return $this->editor_type;
	}

	/**
	 * @return mixed
	 */
	public function getEnhancement() {
		return $this->enhancement;
	}

	/**
	 * @return mixed
	 */
	public function getGalleryType() {
		return $this->gallery_type;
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
	public function getDefaultImageUrl() {
		return $this->default_image_url;
	}

	/**
	 * @return mixed
	 */
	public function getVariationConfigurableImages() {
		return $this->variation_configurable_images;
	}

	/**
	 * @return mixed
	 */
	public function getUseSupersizeImages() {
		return $this->use_supersize_images;
	}

	/**
	 * @return mixed
	 */
	public function getWatermarkMode() {
		return $this->watermark_mode;
	}

	/**
	 * @return mixed
	 */
	public function getWatermarkImage() {
		return $this->watermark_image;
	}

	/**
	 * @return mixed
	 */
	public function getWatermarkSettings() {
		return $this->watermark_settings;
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
	public function setTitle($value) {
		$this->title = $value;
		return $this;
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
	public function setSubtitleMode($value) {
		$this->subtitle_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubtitleTemplate($value) {
		$this->subtitle_template = $value;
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
	public function setConditionAttribute($value) {
		$this->condition_attribute = $value;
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
	public function setConditionNoteTemplate($value) {
		$this->condition_note_template = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductDetails($value) {
		$this->product_details = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCutLongTitles($value) {
		$this->cut_long_titles = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHitCounter($value) {
		$this->hit_counter = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEditorType($value) {
		$this->editor_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEnhancement($value) {
		$this->enhancement = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGalleryType($value) {
		$this->gallery_type = $value;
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
	public function setDefaultImageUrl($value) {
		$this->default_image_url = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVariationConfigurableImages($value) {
		$this->variation_configurable_images = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUseSupersizeImages($value) {
		$this->use_supersize_images = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWatermarkMode($value) {
		$this->watermark_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWatermarkImage($value) {
		$this->watermark_image = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWatermarkSettings($value) {
		$this->watermark_settings = $value;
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