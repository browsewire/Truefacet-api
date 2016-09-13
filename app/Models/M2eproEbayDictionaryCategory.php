<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayDictionaryCategory
 */
class M2eproEbayDictionaryCategory extends Model
{
    protected $table = 'm2epro_ebay_dictionary_category';

    public $timestamps = false;

    protected $fillable = [
        'marketplace_id',
        'category_id',
        'title',
        'parent_category_id',
        'level',
        'is_leaf',
        'features',
        'item_specifics',
        'attribute_set_id',
        'attribute_set'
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
	public function getCategoryId() {
		return $this->category_id;
	}

	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @return mixed
	 */
	public function getParentCategoryId() {
		return $this->parent_category_id;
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
	public function getIsLeaf() {
		return $this->is_leaf;
	}

	/**
	 * @return mixed
	 */
	public function getFeatures() {
		return $this->features;
	}

	/**
	 * @return mixed
	 */
	public function getItemSpecifics() {
		return $this->item_specifics;
	}

	/**
	 * @return mixed
	 */
	public function getAttributeSetId() {
		return $this->attribute_set_id;
	}

	/**
	 * @return mixed
	 */
	public function getAttributeSet() {
		return $this->attribute_set;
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
	public function setCategoryId($value) {
		$this->category_id = $value;
		return $this;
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
	public function setParentCategoryId($value) {
		$this->parent_category_id = $value;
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
	public function setIsLeaf($value) {
		$this->is_leaf = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFeatures($value) {
		$this->features = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setItemSpecifics($value) {
		$this->item_specifics = $value;
		return $this;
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
	public function setAttributeSet($value) {
		$this->attribute_set = $value;
		return $this;
	}



}