<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductFlat1
 */
class CatalogProductFlat1 extends Model
{
    protected $table = 'catalog_product_flat_1';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'attribute_set_id',
        'type_id',
        'cost',
        'custom_design_from',
        'custom_design_to',
        'custom_layout_update',
        'description',
        'enable_googlecheckout',
        'gallery',
        'gift_message_available',
        'has_options',
        'image',
        'image_label',
        'is_recurring',
        'links_exist',
        'links_purchased_separately',
        'links_title',
        'manufacturer',
        'manufacturer_value',
        'media_gallery',
        'meta_description',
        'meta_keyword',
        'meta_title',
        'minimal_price',
        'msrp',
        'msrp_display_actual_price_type',
        'msrp_enabled',
        'name',
        'news_from_date',
        'news_to_date',
        'old_id',
        'price',
        'price_type',
        'price_view',
        'recurring_profile',
        'required_options',
        'samples_title',
        'shipment_type',
        'short_description',
        'sku',
        'sku_type',
        'small_image',
        'small_image_label',
        'special_from_date',
        'special_price',
        'special_to_date',
        'tax_class_id',
        'thumbnail',
        'thumbnail_label',
        'url_key',
        'url_path',
        'visibility',
        'weight',
        'weight_type',
        'app_description',
        'app_name',
        'app_specialist_in',
        'condition_scale',
        'condition_scale_value',
        'handbags_fabric_type',
        'handbag_brand',
        'handbag_brand_value',
        'handbag_length',
        'handbag_type',
        'handbag_type_value',
        'handbag_width',
        'jewelry_brand',
        'jewelry_brand_value',
        'jewelry_length',
        'jewelry_material_type',
        'jewelry_material_type_value',
        'jewelry_width',
        'ring_size',
        'watch_brand',
        'watch_brand_value',
        'watch_material_type',
        'watch_material_type_value',
        'watch_type',
        'watch_type_value',
        'rating_filter',
        'color',
        'condition',
        'condition_value',
        'reward_no_discount',
        'reward_points',
        'case_diameter',
        'case_diameter_value'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAttributeSetId() {
		return $this->attribute_set_id;
	}

	/**
	 * @return mixed
	 */
	public function getTypeId() {
		return $this->type_id;
	}

	/**
	 * @return mixed
	 */
	public function getCost() {
		return $this->cost;
	}

	/**
	 * @return mixed
	 */
	public function getCustomDesignFrom() {
		return $this->custom_design_from;
	}

	/**
	 * @return mixed
	 */
	public function getCustomDesignTo() {
		return $this->custom_design_to;
	}

	/**
	 * @return mixed
	 */
	public function getCustomLayoutUpdate() {
		return $this->custom_layout_update;
	}

	/**
	 * @return mixed
	 */
	public function getDescription() {
		return $this->description;
	}

	/**
	 * @return mixed
	 */
	public function getEnableGooglecheckout() {
		return $this->enable_googlecheckout;
	}

	/**
	 * @return mixed
	 */
	public function getGallery() {
		return $this->gallery;
	}

	/**
	 * @return mixed
	 */
	public function getGiftMessageAvailable() {
		return $this->gift_message_available;
	}

	/**
	 * @return mixed
	 */
	public function getHasOptions() {
		return $this->has_options;
	}

	/**
	 * @return mixed
	 */
	public function getImage() {
		return $this->image;
	}

	/**
	 * @return mixed
	 */
	public function getImageLabel() {
		return $this->image_label;
	}

	/**
	 * @return mixed
	 */
	public function getIsRecurring() {
		return $this->is_recurring;
	}

	/**
	 * @return mixed
	 */
	public function getLinksExist() {
		return $this->links_exist;
	}

	/**
	 * @return mixed
	 */
	public function getLinksPurchasedSeparately() {
		return $this->links_purchased_separately;
	}

	/**
	 * @return mixed
	 */
	public function getLinksTitle() {
		return $this->links_title;
	}

	/**
	 * @return mixed
	 */
	public function getManufacturer() {
		return $this->manufacturer;
	}

	/**
	 * @return mixed
	 */
	public function getManufacturerValue() {
		return $this->manufacturer_value;
	}

	/**
	 * @return mixed
	 */
	public function getMediaGallery() {
		return $this->media_gallery;
	}

	/**
	 * @return mixed
	 */
	public function getMetaDescription() {
		return $this->meta_description;
	}

	/**
	 * @return mixed
	 */
	public function getMetaKeyword() {
		return $this->meta_keyword;
	}

	/**
	 * @return mixed
	 */
	public function getMetaTitle() {
		return $this->meta_title;
	}

	/**
	 * @return mixed
	 */
	public function getMinimalPrice() {
		return $this->minimal_price;
	}

	/**
	 * @return mixed
	 */
	public function getMsrp() {
		return $this->msrp;
	}

	/**
	 * @return mixed
	 */
	public function getMsrpDisplayActualPriceType() {
		return $this->msrp_display_actual_price_type;
	}

	/**
	 * @return mixed
	 */
	public function getMsrpEnabled() {
		return $this->msrp_enabled;
	}

	/**
	 * @return mixed
	 */
	public function getName() {
		return $this->name;
	}

	/**
	 * @return mixed
	 */
	public function getNewsFromDate() {
		return $this->news_from_date;
	}

	/**
	 * @return mixed
	 */
	public function getNewsToDate() {
		return $this->news_to_date;
	}

	/**
	 * @return mixed
	 */
	public function getOldId() {
		return $this->old_id;
	}

	/**
	 * @return mixed
	 */
	public function getPrice() {
		return $this->price;
	}

	/**
	 * @return mixed
	 */
	public function getPriceType() {
		return $this->price_type;
	}

	/**
	 * @return mixed
	 */
	public function getPriceView() {
		return $this->price_view;
	}

	/**
	 * @return mixed
	 */
	public function getRecurringProfile() {
		return $this->recurring_profile;
	}

	/**
	 * @return mixed
	 */
	public function getRequiredOptions() {
		return $this->required_options;
	}

	/**
	 * @return mixed
	 */
	public function getSamplesTitle() {
		return $this->samples_title;
	}

	/**
	 * @return mixed
	 */
	public function getShipmentType() {
		return $this->shipment_type;
	}

	/**
	 * @return mixed
	 */
	public function getShortDescription() {
		return $this->short_description;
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
	public function getSkuType() {
		return $this->sku_type;
	}

	/**
	 * @return mixed
	 */
	public function getSmallImage() {
		return $this->small_image;
	}

	/**
	 * @return mixed
	 */
	public function getSmallImageLabel() {
		return $this->small_image_label;
	}

	/**
	 * @return mixed
	 */
	public function getSpecialFromDate() {
		return $this->special_from_date;
	}

	/**
	 * @return mixed
	 */
	public function getSpecialPrice() {
		return $this->special_price;
	}

	/**
	 * @return mixed
	 */
	public function getSpecialToDate() {
		return $this->special_to_date;
	}

	/**
	 * @return mixed
	 */
	public function getTaxClassId() {
		return $this->tax_class_id;
	}

	/**
	 * @return mixed
	 */
	public function getThumbnail() {
		return $this->thumbnail;
	}

	/**
	 * @return mixed
	 */
	public function getThumbnailLabel() {
		return $this->thumbnail_label;
	}

	/**
	 * @return mixed
	 */
	public function getUrlKey() {
		return $this->url_key;
	}

	/**
	 * @return mixed
	 */
	public function getUrlPath() {
		return $this->url_path;
	}

	/**
	 * @return mixed
	 */
	public function getVisibility() {
		return $this->visibility;
	}

	/**
	 * @return mixed
	 */
	public function getWeight() {
		return $this->weight;
	}

	/**
	 * @return mixed
	 */
	public function getWeightType() {
		return $this->weight_type;
	}

	/**
	 * @return mixed
	 */
	public function getAppDescription() {
		return $this->app_description;
	}

	/**
	 * @return mixed
	 */
	public function getAppName() {
		return $this->app_name;
	}

	/**
	 * @return mixed
	 */
	public function getAppSpecialistIn() {
		return $this->app_specialist_in;
	}

	/**
	 * @return mixed
	 */
	public function getConditionScale() {
		return $this->condition_scale;
	}

	/**
	 * @return mixed
	 */
	public function getConditionScaleValue() {
		return $this->condition_scale_value;
	}

	/**
	 * @return mixed
	 */
	public function getHandbagsFabricType() {
		return $this->handbags_fabric_type;
	}

	/**
	 * @return mixed
	 */
	public function getHandbagBrand() {
		return $this->handbag_brand;
	}

	/**
	 * @return mixed
	 */
	public function getHandbagBrandValue() {
		return $this->handbag_brand_value;
	}

	/**
	 * @return mixed
	 */
	public function getHandbagLength() {
		return $this->handbag_length;
	}

	/**
	 * @return mixed
	 */
	public function getHandbagType() {
		return $this->handbag_type;
	}

	/**
	 * @return mixed
	 */
	public function getHandbagTypeValue() {
		return $this->handbag_type_value;
	}

	/**
	 * @return mixed
	 */
	public function getHandbagWidth() {
		return $this->handbag_width;
	}

	/**
	 * @return mixed
	 */
	public function getJewelryBrand() {
		return $this->jewelry_brand;
	}

	/**
	 * @return mixed
	 */
	public function getJewelryBrandValue() {
		return $this->jewelry_brand_value;
	}

	/**
	 * @return mixed
	 */
	public function getJewelryLength() {
		return $this->jewelry_length;
	}

	/**
	 * @return mixed
	 */
	public function getJewelryMaterialType() {
		return $this->jewelry_material_type;
	}

	/**
	 * @return mixed
	 */
	public function getJewelryMaterialTypeValue() {
		return $this->jewelry_material_type_value;
	}

	/**
	 * @return mixed
	 */
	public function getJewelryWidth() {
		return $this->jewelry_width;
	}

	/**
	 * @return mixed
	 */
	public function getRingSize() {
		return $this->ring_size;
	}

	/**
	 * @return mixed
	 */
	public function getWatchBrand() {
		return $this->watch_brand;
	}

	/**
	 * @return mixed
	 */
	public function getWatchBrandValue() {
		return $this->watch_brand_value;
	}

	/**
	 * @return mixed
	 */
	public function getWatchMaterialType() {
		return $this->watch_material_type;
	}

	/**
	 * @return mixed
	 */
	public function getWatchMaterialTypeValue() {
		return $this->watch_material_type_value;
	}

	/**
	 * @return mixed
	 */
	public function getWatchType() {
		return $this->watch_type;
	}

	/**
	 * @return mixed
	 */
	public function getWatchTypeValue() {
		return $this->watch_type_value;
	}

	/**
	 * @return mixed
	 */
	public function getRatingFilter() {
		return $this->rating_filter;
	}

	/**
	 * @return mixed
	 */
	public function getColor() {
		return $this->color;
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
	public function getConditionValue() {
		return $this->condition_value;
	}

	/**
	 * @return mixed
	 */
	public function getRewardNoDiscount() {
		return $this->reward_no_discount;
	}

	/**
	 * @return mixed
	 */
	public function getRewardPoints() {
		return $this->reward_points;
	}

	/**
	 * @return mixed
	 */
	public function getCaseDiameter() {
		return $this->case_diameter;
	}

	/**
	 * @return mixed
	 */
	public function getCaseDiameterValue() {
		return $this->case_diameter_value;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setAttributeSetId($value) {
		$this->attribute_set_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTypeId($value) {
		$this->type_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCost($value) {
		$this->cost = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomDesignFrom($value) {
		$this->custom_design_from = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomDesignTo($value) {
		$this->custom_design_to = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomLayoutUpdate($value) {
		$this->custom_layout_update = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDescription($value) {
		$this->description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEnableGooglecheckout($value) {
		$this->enable_googlecheckout = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGallery($value) {
		$this->gallery = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGiftMessageAvailable($value) {
		$this->gift_message_available = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHasOptions($value) {
		$this->has_options = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setImage($value) {
		$this->image = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setImageLabel($value) {
		$this->image_label = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsRecurring($value) {
		$this->is_recurring = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinksExist($value) {
		$this->links_exist = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinksPurchasedSeparately($value) {
		$this->links_purchased_separately = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinksTitle($value) {
		$this->links_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setManufacturer($value) {
		$this->manufacturer = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setManufacturerValue($value) {
		$this->manufacturer_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMediaGallery($value) {
		$this->media_gallery = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMetaDescription($value) {
		$this->meta_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMetaKeyword($value) {
		$this->meta_keyword = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMetaTitle($value) {
		$this->meta_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMinimalPrice($value) {
		$this->minimal_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMsrp($value) {
		$this->msrp = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMsrpDisplayActualPriceType($value) {
		$this->msrp_display_actual_price_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMsrpEnabled($value) {
		$this->msrp_enabled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setName($value) {
		$this->name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNewsFromDate($value) {
		$this->news_from_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNewsToDate($value) {
		$this->news_to_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOldId($value) {
		$this->old_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPrice($value) {
		$this->price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceType($value) {
		$this->price_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceView($value) {
		$this->price_view = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRecurringProfile($value) {
		$this->recurring_profile = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRequiredOptions($value) {
		$this->required_options = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSamplesTitle($value) {
		$this->samples_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShipmentType($value) {
		$this->shipment_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShortDescription($value) {
		$this->short_description = $value;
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
	public function setSkuType($value) {
		$this->sku_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSmallImage($value) {
		$this->small_image = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSmallImageLabel($value) {
		$this->small_image_label = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSpecialFromDate($value) {
		$this->special_from_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSpecialPrice($value) {
		$this->special_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSpecialToDate($value) {
		$this->special_to_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxClassId($value) {
		$this->tax_class_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setThumbnail($value) {
		$this->thumbnail = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setThumbnailLabel($value) {
		$this->thumbnail_label = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUrlKey($value) {
		$this->url_key = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUrlPath($value) {
		$this->url_path = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVisibility($value) {
		$this->visibility = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeight($value) {
		$this->weight = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeightType($value) {
		$this->weight_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAppDescription($value) {
		$this->app_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAppName($value) {
		$this->app_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAppSpecialistIn($value) {
		$this->app_specialist_in = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConditionScale($value) {
		$this->condition_scale = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConditionScaleValue($value) {
		$this->condition_scale_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHandbagsFabricType($value) {
		$this->handbags_fabric_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHandbagBrand($value) {
		$this->handbag_brand = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHandbagBrandValue($value) {
		$this->handbag_brand_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHandbagLength($value) {
		$this->handbag_length = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHandbagType($value) {
		$this->handbag_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHandbagTypeValue($value) {
		$this->handbag_type_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHandbagWidth($value) {
		$this->handbag_width = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setJewelryBrand($value) {
		$this->jewelry_brand = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setJewelryBrandValue($value) {
		$this->jewelry_brand_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setJewelryLength($value) {
		$this->jewelry_length = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setJewelryMaterialType($value) {
		$this->jewelry_material_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setJewelryMaterialTypeValue($value) {
		$this->jewelry_material_type_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setJewelryWidth($value) {
		$this->jewelry_width = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRingSize($value) {
		$this->ring_size = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWatchBrand($value) {
		$this->watch_brand = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWatchBrandValue($value) {
		$this->watch_brand_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWatchMaterialType($value) {
		$this->watch_material_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWatchMaterialTypeValue($value) {
		$this->watch_material_type_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWatchType($value) {
		$this->watch_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWatchTypeValue($value) {
		$this->watch_type_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRatingFilter($value) {
		$this->rating_filter = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setColor($value) {
		$this->color = $value;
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
	public function setConditionValue($value) {
		$this->condition_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardNoDiscount($value) {
		$this->reward_no_discount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardPoints($value) {
		$this->reward_points = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCaseDiameter($value) {
		$this->case_diameter = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCaseDiameterValue($value) {
		$this->case_diameter_value = $value;
		return $this;
	}



}