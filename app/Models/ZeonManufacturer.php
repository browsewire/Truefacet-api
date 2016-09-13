<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ZeonManufacturer
 */
class ZeonManufacturer extends Model
{
    protected $table = 'zeon_manufacturer';

    protected $primaryKey = 'manufacturer_id';

	public $timestamps = false;

    protected $fillable = [
        'manufacturer',
        'status',
        'is_display_home',
        'identifier',
        'manufacturer_logo',
        'manufacturer_banner',
        'description',
        'sort_order',
        'meta_keywords',
        'meta_description',
        'creation_time',
        'update_time',
        'includein_navigation',
        'navigation_image',
        'meta_title',
        'blog_description'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getManufacturer() {
		return $this->manufacturer;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
	}

	/**
	 * @return mixed
	 */
	public function getIsDisplayHome() {
		return $this->is_display_home;
	}

	/**
	 * @return mixed
	 */
	public function getIdentifier() {
		return $this->identifier;
	}

	/**
	 * @return mixed
	 */
	public function getManufacturerLogo() {
		return $this->manufacturer_logo;
	}

	/**
	 * @return mixed
	 */
	public function getManufacturerBanner() {
		return $this->manufacturer_banner;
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
	public function getSortOrder() {
		return $this->sort_order;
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
	public function getMetaDescription() {
		return $this->meta_description;
	}

	/**
	 * @return mixed
	 */
	public function getCreationTime() {
		return $this->creation_time;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateTime() {
		return $this->update_time;
	}

	/**
	 * @return mixed
	 */
	public function getIncludeinNavigation() {
		return $this->includein_navigation;
	}

	/**
	 * @return mixed
	 */
	public function getNavigationImage() {
		return $this->navigation_image;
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
	public function getBlogDescription() {
		return $this->blog_description;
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
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsDisplayHome($value) {
		$this->is_display_home = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIdentifier($value) {
		$this->identifier = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setManufacturerLogo($value) {
		$this->manufacturer_logo = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setManufacturerBanner($value) {
		$this->manufacturer_banner = $value;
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
	public function setSortOrder($value) {
		$this->sort_order = $value;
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
	public function setMetaDescription($value) {
		$this->meta_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreationTime($value) {
		$this->creation_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateTime($value) {
		$this->update_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIncludeinNavigation($value) {
		$this->includein_navigation = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNavigationImage($value) {
		$this->navigation_image = $value;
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
	public function setBlogDescription($value) {
		$this->blog_description = $value;
		return $this;
	}



}