<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproAmazonDictionaryCategory
 */
class M2eproAmazonDictionaryCategory extends Model
{
    protected $table = 'm2epro_amazon_dictionary_category';

    public $timestamps = false;

    protected $fillable = [
        'category_id',
        'marketplace_id',
        'parent_category_id',
        'node_hash',
        'xsd_hash',
        'title',
        'path',
        'item_types',
        'browsenode_id',
        'is_listable',
        'sorder'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCategoryId() {
		return $this->category_id;
	}

	/**
	 * @return mixed
	 */
	public function getMarketplaceId() {
		return $this->marketplace_id;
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
	public function getNodeHash() {
		return $this->node_hash;
	}

	/**
	 * @return mixed
	 */
	public function getXsdHash() {
		return $this->xsd_hash;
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
	public function getPath() {
		return $this->path;
	}

	/**
	 * @return mixed
	 */
	public function getItemTypes() {
		return $this->item_types;
	}

	/**
	 * @return mixed
	 */
	public function getBrowsenodeId() {
		return $this->browsenode_id;
	}

	/**
	 * @return mixed
	 */
	public function getIsListable() {
		return $this->is_listable;
	}

	/**
	 * @return mixed
	 */
	public function getSorder() {
		return $this->sorder;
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
	public function setMarketplaceId($value) {
		$this->marketplace_id = $value;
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
	public function setNodeHash($value) {
		$this->node_hash = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setXsdHash($value) {
		$this->xsd_hash = $value;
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
	public function setPath($value) {
		$this->path = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setItemTypes($value) {
		$this->item_types = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrowsenodeId($value) {
		$this->browsenode_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsListable($value) {
		$this->is_listable = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSorder($value) {
		$this->sorder = $value;
		return $this;
	}



}