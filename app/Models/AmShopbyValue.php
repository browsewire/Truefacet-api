<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AmShopbyValue
 */
class AmShopbyValue extends Model
{
    protected $table = 'am_shopby_value';

    protected $primaryKey = 'value_id';

	public $timestamps = false;

    protected $fillable = [
        'option_id',
        'filter_id',
        'is_featured',
        'img_small',
        'img_medium',
        'img_big',
        'meta_title',
        'meta_descr',
        'title',
        'descr',
        'cms_block'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getOptionId() {
		return $this->option_id;
	}

	/**
	 * @return mixed
	 */
	public function getFilterId() {
		return $this->filter_id;
	}

	/**
	 * @return mixed
	 */
	public function getIsFeatured() {
		return $this->is_featured;
	}

	/**
	 * @return mixed
	 */
	public function getImgSmall() {
		return $this->img_small;
	}

	/**
	 * @return mixed
	 */
	public function getImgMedium() {
		return $this->img_medium;
	}

	/**
	 * @return mixed
	 */
	public function getImgBig() {
		return $this->img_big;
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
	public function getMetaDescr() {
		return $this->meta_descr;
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
	public function getDescr() {
		return $this->descr;
	}

	/**
	 * @return mixed
	 */
	public function getCmsBlock() {
		return $this->cms_block;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setOptionId($value) {
		$this->option_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFilterId($value) {
		$this->filter_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsFeatured($value) {
		$this->is_featured = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setImgSmall($value) {
		$this->img_small = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setImgMedium($value) {
		$this->img_medium = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setImgBig($value) {
		$this->img_big = $value;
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
	public function setMetaDescr($value) {
		$this->meta_descr = $value;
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
	public function setDescr($value) {
		$this->descr = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCmsBlock($value) {
		$this->cms_block = $value;
		return $this;
	}



}