<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductFlat2
 */
class CatalogProductFlat2 extends Model
{
    protected $table = 'catalog_product_flat_2';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'attribute_set_id',
        'type_id',
        'activation_information',
        'color',
        'color_value',
        'computer_manufacturers',
        'computer_manufacturers_value',
        'contrast_ratio',
        'contrast_ratio_value',
        'cost',
        'country_orgin',
        'cpu_speed',
        'cpu_speed_value',
        'custom_design_from',
        'custom_design_to',
        'custom_layout_update',
        'description',
        'dimension',
        'enable_googlecheckout',
        'finish',
        'gallery',
        'gender',
        'gender_value',
        'gift_message_available',
        'harddrive_speed',
        'hardrive',
        'has_options',
        'image',
        'image_label',
        'in_depth',
        'is_recurring',
        'links_exist',
        'links_purchased_separately',
        'links_title',
        'manufacturer',
        'manufacturer_value',
        'max_resolution',
        'media_gallery',
        'megapixels',
        'megapixels_value',
        'memory',
        'meta_description',
        'meta_keyword',
        'meta_title',
        'minimal_price',
        'model',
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
        'processor',
        'ram_size',
        'recurring_profile',
        'required_options',
        'response_time',
        'room',
        'room_value',
        'samples_title',
        'screensize',
        'shape',
        'shipment_type',
        'shirt_size',
        'shirt_size_value',
        'shoe_size',
        'shoe_size_value',
        'shoe_type',
        'shoe_type_value',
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
        'weight_type'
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
	public function getActivationInformation() {
		return $this->activation_information;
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
	public function getColorValue() {
		return $this->color_value;
	}

	/**
	 * @return mixed
	 */
	public function getComputerManufacturers() {
		return $this->computer_manufacturers;
	}

	/**
	 * @return mixed
	 */
	public function getComputerManufacturersValue() {
		return $this->computer_manufacturers_value;
	}

	/**
	 * @return mixed
	 */
	public function getContrastRatio() {
		return $this->contrast_ratio;
	}

	/**
	 * @return mixed
	 */
	public function getContrastRatioValue() {
		return $this->contrast_ratio_value;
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
	public function getCountryOrgin() {
		return $this->country_orgin;
	}

	/**
	 * @return mixed
	 */
	public function getCpuSpeed() {
		return $this->cpu_speed;
	}

	/**
	 * @return mixed
	 */
	public function getCpuSpeedValue() {
		return $this->cpu_speed_value;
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
	public function getDimension() {
		return $this->dimension;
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
	public function getFinish() {
		return $this->finish;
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
	public function getGender() {
		return $this->gender;
	}

	/**
	 * @return mixed
	 */
	public function getGenderValue() {
		return $this->gender_value;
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
	public function getHarddriveSpeed() {
		return $this->harddrive_speed;
	}

	/**
	 * @return mixed
	 */
	public function getHardrive() {
		return $this->hardrive;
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
	public function getInDepth() {
		return $this->in_depth;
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
	public function getMaxResolution() {
		return $this->max_resolution;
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
	public function getMegapixels() {
		return $this->megapixels;
	}

	/**
	 * @return mixed
	 */
	public function getMegapixelsValue() {
		return $this->megapixels_value;
	}

	/**
	 * @return mixed
	 */
	public function getMemory() {
		return $this->memory;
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
	public function getModel() {
		return $this->model;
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
	public function getProcessor() {
		return $this->processor;
	}

	/**
	 * @return mixed
	 */
	public function getRamSize() {
		return $this->ram_size;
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
	public function getResponseTime() {
		return $this->response_time;
	}

	/**
	 * @return mixed
	 */
	public function getRoom() {
		return $this->room;
	}

	/**
	 * @return mixed
	 */
	public function getRoomValue() {
		return $this->room_value;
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
	public function getScreensize() {
		return $this->screensize;
	}

	/**
	 * @return mixed
	 */
	public function getShape() {
		return $this->shape;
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
	public function getShirtSize() {
		return $this->shirt_size;
	}

	/**
	 * @return mixed
	 */
	public function getShirtSizeValue() {
		return $this->shirt_size_value;
	}

	/**
	 * @return mixed
	 */
	public function getShoeSize() {
		return $this->shoe_size;
	}

	/**
	 * @return mixed
	 */
	public function getShoeSizeValue() {
		return $this->shoe_size_value;
	}

	/**
	 * @return mixed
	 */
	public function getShoeType() {
		return $this->shoe_type;
	}

	/**
	 * @return mixed
	 */
	public function getShoeTypeValue() {
		return $this->shoe_type_value;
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
	public function setActivationInformation($value) {
		$this->activation_information = $value;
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
	public function setColorValue($value) {
		$this->color_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setComputerManufacturers($value) {
		$this->computer_manufacturers = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setComputerManufacturersValue($value) {
		$this->computer_manufacturers_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setContrastRatio($value) {
		$this->contrast_ratio = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setContrastRatioValue($value) {
		$this->contrast_ratio_value = $value;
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
	public function setCountryOrgin($value) {
		$this->country_orgin = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCpuSpeed($value) {
		$this->cpu_speed = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCpuSpeedValue($value) {
		$this->cpu_speed_value = $value;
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
	public function setDimension($value) {
		$this->dimension = $value;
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
	public function setFinish($value) {
		$this->finish = $value;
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
	public function setGender($value) {
		$this->gender = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGenderValue($value) {
		$this->gender_value = $value;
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
	public function setHarddriveSpeed($value) {
		$this->harddrive_speed = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHardrive($value) {
		$this->hardrive = $value;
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
	public function setInDepth($value) {
		$this->in_depth = $value;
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
	public function setMaxResolution($value) {
		$this->max_resolution = $value;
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
	public function setMegapixels($value) {
		$this->megapixels = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMegapixelsValue($value) {
		$this->megapixels_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMemory($value) {
		$this->memory = $value;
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
	public function setModel($value) {
		$this->model = $value;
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
	public function setProcessor($value) {
		$this->processor = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRamSize($value) {
		$this->ram_size = $value;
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
	public function setResponseTime($value) {
		$this->response_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRoom($value) {
		$this->room = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRoomValue($value) {
		$this->room_value = $value;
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
	public function setScreensize($value) {
		$this->screensize = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShape($value) {
		$this->shape = $value;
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
	public function setShirtSize($value) {
		$this->shirt_size = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShirtSizeValue($value) {
		$this->shirt_size_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShoeSize($value) {
		$this->shoe_size = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShoeSizeValue($value) {
		$this->shoe_size_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShoeType($value) {
		$this->shoe_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShoeTypeValue($value) {
		$this->shoe_type_value = $value;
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



}