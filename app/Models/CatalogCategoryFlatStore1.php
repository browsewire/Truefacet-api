<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogCategoryFlatStore1
 *
 * TODO existence of "Starting At" and "Up To Discount" columns mess this up
 */
class CatalogCategoryFlatStore1 extends Model
{
    protected $table = 'catalog_category_flat_store_1';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'parent_id',
        'path',
        'position',
        'level',
        'children_count',
        'store_id',
        'all_children',
        'available_sort_by',
        'banner_associated_imageblock',
        'children',
        'custom_apply_to_products',
        'custom_design',
        'custom_design_from',
        'custom_design_to',
        'custom_layout_update',
        'custom_use_parent_settings',
        'default_sort_by',
        'description',
        'display_mode',
        'featured_description',
        'featured_image',
        'featured_position',
        'filter_price_range',
        'hover_image1',
        'hover_image2',
        'hover_image3',
        'hover_image4',
        'hover_image_href1',
        'hover_image_href2',
        'hover_image_href3',
        'hover_image_href4',
        'hover_image_name1',
        'hover_image_name2',
        'hover_image_name3',
        'hover_image_name4',
        'image',
        'image1',
        'include_in_home_page',
        'include_in_menu',
        'is_active',
        'is_anchor',
        'landing_page',
        'meta_description',
        'meta_keywords',
        'meta_title',
        'name',
        'page_layout',
        'path_in_store',
        'Starting At',
        'thumbnail',
        'Up to Discount',
        'url_key',
        'url_path',
        'virtual_category'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getParentId() {
		return $this->parent_id;
	}

	/**
	 * @return mixed
	 */
	public function getPath() {
		return $this->path;
	}

	/**
	 * @return mixed
	 */
	public function getPosition() {
		return $this->position;
	}

	/**
	 * @return mixed
	 */
	public function getLevel() {
		return $this->level;
	}

	/**
	 * @return mixed
	 */
	public function getChildrenCount() {
		return $this->children_count;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getAllChildren() {
		return $this->all_children;
	}

	/**
	 * @return mixed
	 */
	public function getAvailableSortBy() {
		return $this->available_sort_by;
	}

	/**
	 * @return mixed
	 */
	public function getBannerAssociatedImageblock() {
		return $this->banner_associated_imageblock;
	}

	/**
	 * @return mixed
	 */
	public function getChildren() {
		return $this->children;
	}

	/**
	 * @return mixed
	 */
	public function getCustomApplyToProducts() {
		return $this->custom_apply_to_products;
	}

	/**
	 * @return mixed
	 */
	public function getCustomDesign() {
		return $this->custom_design;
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
	public function getCustomUseParentSettings() {
		return $this->custom_use_parent_settings;
	}

	/**
	 * @return mixed
	 */
	public function getDefaultSortBy() {
		return $this->default_sort_by;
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
	public function getDisplayMode() {
		return $this->display_mode;
	}

	/**
	 * @return mixed
	 */
	public function getFeaturedDescription() {
		return $this->featured_description;
	}

	/**
	 * @return mixed
	 */
	public function getFeaturedImage() {
		return $this->featured_image;
	}

	/**
	 * @return mixed
	 */
	public function getFeaturedPosition() {
		return $this->featured_position;
	}

	/**
	 * @return mixed
	 */
	public function getFilterPriceRange() {
		return $this->filter_price_range;
	}

	/**
	 * @return mixed
	 */
	public function getHoverImage1() {
		return $this->hover_image1;
	}

	/**
	 * @return mixed
	 */
	public function getHoverImage2() {
		return $this->hover_image2;
	}

	/**
	 * @return mixed
	 */
	public function getHoverImage3() {
		return $this->hover_image3;
	}

	/**
	 * @return mixed
	 */
	public function getHoverImage4() {
		return $this->hover_image4;
	}

	/**
	 * @return mixed
	 */
	public function getHoverImageHref1() {
		return $this->hover_image_href1;
	}

	/**
	 * @return mixed
	 */
	public function getHoverImageHref2() {
		return $this->hover_image_href2;
	}

	/**
	 * @return mixed
	 */
	public function getHoverImageHref3() {
		return $this->hover_image_href3;
	}

	/**
	 * @return mixed
	 */
	public function getHoverImageHref4() {
		return $this->hover_image_href4;
	}

	/**
	 * @return mixed
	 */
	public function getHoverImageName1() {
		return $this->hover_image_name1;
	}

	/**
	 * @return mixed
	 */
	public function getHoverImageName2() {
		return $this->hover_image_name2;
	}

	/**
	 * @return mixed
	 */
	public function getHoverImageName3() {
		return $this->hover_image_name3;
	}

	/**
	 * @return mixed
	 */
	public function getHoverImageName4() {
		return $this->hover_image_name4;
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
	public function getImage1() {
		return $this->image1;
	}

	/**
	 * @return mixed
	 */
	public function getIncludeInHomePage() {
		return $this->include_in_home_page;
	}

	/**
	 * @return mixed
	 */
	public function getIncludeInMenu() {
		return $this->include_in_menu;
	}

	/**
	 * @return mixed
	 */
	public function getIsActive() {
		return $this->is_active;
	}

	/**
	 * @return mixed
	 */
	public function getIsAnchor() {
		return $this->is_anchor;
	}

	/**
	 * @return mixed
	 */
	public function getLandingPage() {
		return $this->landing_page;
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
	public function getMetaKeywords() {
		return $this->meta_keywords;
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
	public function getName() {
		return $this->name;
	}

	/**
	 * @return mixed
	 */
	public function getPageLayout() {
		return $this->page_layout;
	}

	/**
	 * @return mixed
	 */
	public function getPathInStore() {
		return $this->path_in_store;
	}

	/**
	 * @return mixed
	 */
	/*
	public function getStartingAt() {
		return $this->startingAt;
	}
	*/

	/**
	 * @return mixed
	 */
	public function getThumbnail() {
		return $this->thumbnail;
	}

	/**
	 * @return mixed
	 */
	/*
	public function getUpToDiscount() {
		return $this->Up to Discount;
	}
	*/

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
	public function getVirtualCategory() {
		return $this->virtual_category;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setParentId($value) {
		$this->parent_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPath($value) {
		$this->path = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPosition($value) {
		$this->position = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLevel($value) {
		$this->level = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setChildrenCount($value) {
		$this->children_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAllChildren($value) {
		$this->all_children = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAvailableSortBy($value) {
		$this->available_sort_by = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBannerAssociatedImageblock($value) {
		$this->banner_associated_imageblock = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setChildren($value) {
		$this->children = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomApplyToProducts($value) {
		$this->custom_apply_to_products = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomDesign($value) {
		$this->custom_design = $value;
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
	public function setCustomUseParentSettings($value) {
		$this->custom_use_parent_settings = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDefaultSortBy($value) {
		$this->default_sort_by = $value;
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
	public function setDisplayMode($value) {
		$this->display_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFeaturedDescription($value) {
		$this->featured_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFeaturedImage($value) {
		$this->featured_image = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFeaturedPosition($value) {
		$this->featured_position = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFilterPriceRange($value) {
		$this->filter_price_range = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHoverImage1($value) {
		$this->hover_image1 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHoverImage2($value) {
		$this->hover_image2 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHoverImage3($value) {
		$this->hover_image3 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHoverImage4($value) {
		$this->hover_image4 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHoverImageHref1($value) {
		$this->hover_image_href1 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHoverImageHref2($value) {
		$this->hover_image_href2 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHoverImageHref3($value) {
		$this->hover_image_href3 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHoverImageHref4($value) {
		$this->hover_image_href4 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHoverImageName1($value) {
		$this->hover_image_name1 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHoverImageName2($value) {
		$this->hover_image_name2 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHoverImageName3($value) {
		$this->hover_image_name3 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHoverImageName4($value) {
		$this->hover_image_name4 = $value;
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
	public function setImage1($value) {
		$this->image1 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIncludeInHomePage($value) {
		$this->include_in_home_page = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIncludeInMenu($value) {
		$this->include_in_menu = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsActive($value) {
		$this->is_active = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsAnchor($value) {
		$this->is_anchor = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLandingPage($value) {
		$this->landing_page = $value;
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
	public function setMetaKeywords($value) {
		$this->meta_keywords = $value;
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
	public function setName($value) {
		$this->name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPageLayout($value) {
		$this->page_layout = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPathInStore($value) {
		$this->path_in_store = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	/*
	public function setStartingAt($value) {
		$this->Starting At = $value;
		return $this;
	}
	*/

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
	/*
	public function setUpToDiscount($value) {
		$this->Up to Discount = $value;
		return $this;
	}
	*/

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
	public function setVirtualCategory($value) {
		$this->virtual_category = $value;
		return $this;
	}



}