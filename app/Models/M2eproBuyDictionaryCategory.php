<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproBuyDictionaryCategory
 */
class M2eproBuyDictionaryCategory extends Model
{
    protected $table = 'm2epro_buy_dictionary_category';

    public $timestamps = false;

    protected $fillable = [
        'category_id',
        'node_id',
        'native_id',
        'parent_category_id',
        'title',
        'path',
        'is_listable',
        'attributes',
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
	public function getNodeId() {
		return $this->node_id;
	}

	/**
	 * @return mixed
	 */
	public function getNativeId() {
		return $this->native_id;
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
	public function getIsListable() {
		return $this->is_listable;
	}

	/**
	 * @return mixed
	 */
	public function getAttributes() {
		return $this->attributes;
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
	public function setNodeId($value) {
		$this->node_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNativeId($value) {
		$this->native_id = $value;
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
	public function setIsListable($value) {
		$this->is_listable = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAttributes($value) {
		$this->attributes = $value;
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