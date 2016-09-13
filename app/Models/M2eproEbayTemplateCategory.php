<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayTemplateCategory
 */
class M2eproEbayTemplateCategory extends Model
{
    protected $table = 'm2epro_ebay_template_category';

    public $timestamps = false;

    protected $fillable = [
        'marketplace_id',
        'category_main_id',
        'category_main_path',
        'category_main_mode',
        'category_main_attribute',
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
	public function getCategoryMainId() {
		return $this->category_main_id;
	}

	/**
	 * @return mixed
	 */
	public function getCategoryMainPath() {
		return $this->category_main_path;
	}

	/**
	 * @return mixed
	 */
	public function getCategoryMainMode() {
		return $this->category_main_mode;
	}

	/**
	 * @return mixed
	 */
	public function getCategoryMainAttribute() {
		return $this->category_main_attribute;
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
	public function setCategoryMainId($value) {
		$this->category_main_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategoryMainPath($value) {
		$this->category_main_path = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategoryMainMode($value) {
		$this->category_main_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategoryMainAttribute($value) {
		$this->category_main_attribute = $value;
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