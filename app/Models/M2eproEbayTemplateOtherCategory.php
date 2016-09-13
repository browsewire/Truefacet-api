<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayTemplateOtherCategory
 */
class M2eproEbayTemplateOtherCategory extends Model
{
    protected $table = 'm2epro_ebay_template_other_category';

    public $timestamps = false;

    protected $fillable = [
        'marketplace_id',
        'account_id',
        'category_secondary_id',
        'category_secondary_path',
        'category_secondary_mode',
        'category_secondary_attribute',
        'store_category_main_id',
        'store_category_main_path',
        'store_category_main_mode',
        'store_category_main_attribute',
        'store_category_secondary_id',
        'store_category_secondary_path',
        'store_category_secondary_mode',
        'store_category_secondary_attribute',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getMarketplaceId() {
		return $this->marketplace_id;
	}

	/**
	 * @return mixed
	 */
	public function getAccountId() {
		return $this->account_id;
	}

	/**
	 * @return mixed
	 */
	public function getCategorySecondaryId() {
		return $this->category_secondary_id;
	}

	/**
	 * @return mixed
	 */
	public function getCategorySecondaryPath() {
		return $this->category_secondary_path;
	}

	/**
	 * @return mixed
	 */
	public function getCategorySecondaryMode() {
		return $this->category_secondary_mode;
	}

	/**
	 * @return mixed
	 */
	public function getCategorySecondaryAttribute() {
		return $this->category_secondary_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getStoreCategoryMainId() {
		return $this->store_category_main_id;
	}

	/**
	 * @return mixed
	 */
	public function getStoreCategoryMainPath() {
		return $this->store_category_main_path;
	}

	/**
	 * @return mixed
	 */
	public function getStoreCategoryMainMode() {
		return $this->store_category_main_mode;
	}

	/**
	 * @return mixed
	 */
	public function getStoreCategoryMainAttribute() {
		return $this->store_category_main_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getStoreCategorySecondaryId() {
		return $this->store_category_secondary_id;
	}

	/**
	 * @return mixed
	 */
	public function getStoreCategorySecondaryPath() {
		return $this->store_category_secondary_path;
	}

	/**
	 * @return mixed
	 */
	public function getStoreCategorySecondaryMode() {
		return $this->store_category_secondary_mode;
	}

	/**
	 * @return mixed
	 */
	public function getStoreCategorySecondaryAttribute() {
		return $this->store_category_secondary_attribute;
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
	public function setMarketplaceId($value) {
		$this->marketplace_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAccountId($value) {
		$this->account_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategorySecondaryId($value) {
		$this->category_secondary_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategorySecondaryPath($value) {
		$this->category_secondary_path = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategorySecondaryMode($value) {
		$this->category_secondary_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategorySecondaryAttribute($value) {
		$this->category_secondary_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreCategoryMainId($value) {
		$this->store_category_main_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreCategoryMainPath($value) {
		$this->store_category_main_path = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreCategoryMainMode($value) {
		$this->store_category_main_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreCategoryMainAttribute($value) {
		$this->store_category_main_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreCategorySecondaryId($value) {
		$this->store_category_secondary_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreCategorySecondaryPath($value) {
		$this->store_category_secondary_path = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreCategorySecondaryMode($value) {
		$this->store_category_secondary_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreCategorySecondaryAttribute($value) {
		$this->store_category_secondary_attribute = $value;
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