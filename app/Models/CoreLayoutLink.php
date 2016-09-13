<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreLayoutLink
 */
class CoreLayoutLink extends Model
{
    protected $table = 'core_layout_link';

    protected $primaryKey = 'layout_link_id';

	public $timestamps = false;

    protected $fillable = [
        'store_id',
        'area',
        'package',
        'theme',
        'layout_update_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getArea() {
		return $this->area;
	}

	/**
	 * @return mixed
	 */
	public function getPackage() {
		return $this->package;
	}

	/**
	 * @return mixed
	 */
	public function getTheme() {
		return $this->theme;
	}

	/**
	 * @return mixed
	 */
	public function getLayoutUpdateId() {
		return $this->layout_update_id;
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
	public function setArea($value) {
		$this->area = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPackage($value) {
		$this->package = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTheme($value) {
		$this->theme = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLayoutUpdateId($value) {
		$this->layout_update_id = $value;
		return $this;
	}



}