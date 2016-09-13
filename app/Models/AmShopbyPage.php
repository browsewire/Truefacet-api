<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AmShopbyPage
 */
class AmShopbyPage extends Model
{
    protected $table = 'am_shopby_page';

    protected $primaryKey = 'page_id';

	public $timestamps = false;

    protected $fillable = [
        'num',
        'use_cat',
        'url',
        'cms_block',
        'title',
        'meta_title',
        'meta_descr',
        'cond'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getNum() {
		return $this->num;
	}

	/**
	 * @return mixed
	 */
	public function getUseCat() {
		return $this->use_cat;
	}

	/**
	 * @return mixed
	 */
	public function getUrl() {
		return $this->url;
	}

	/**
	 * @return mixed
	 */
	public function getCmsBlock() {
		return $this->cms_block;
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
	public function getCond() {
		return $this->cond;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setNum($value) {
		$this->num = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUseCat($value) {
		$this->use_cat = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUrl($value) {
		$this->url = $value;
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
	public function setCond($value) {
		$this->cond = $value;
		return $this;
	}



}