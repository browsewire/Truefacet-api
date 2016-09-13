<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class MyboxPriceHandbags
 */
class MyboxPriceHandbags extends Model
{
    protected $table = 'mybox_price_handbags';

    public $timestamps = false;

    protected $fillable = [
        'brand',
        'brand_percent',
        'nw_percent',
        'ex_percent',
        'vg_percent',
        'gd_percent'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getBrand() {
		return $this->brand;
	}

	/**
	 * @return mixed
	 */
	public function getBrandPercent() {
		return $this->brand_percent;
	}

	/**
	 * @return mixed
	 */
	public function getNwPercent() {
		return $this->nw_percent;
	}

	/**
	 * @return mixed
	 */
	public function getExPercent() {
		return $this->ex_percent;
	}

	/**
	 * @return mixed
	 */
	public function getVgPercent() {
		return $this->vg_percent;
	}

	/**
	 * @return mixed
	 */
	public function getGdPercent() {
		return $this->gd_percent;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrand($value) {
		$this->brand = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrandPercent($value) {
		$this->brand_percent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNwPercent($value) {
		$this->nw_percent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExPercent($value) {
		$this->ex_percent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVgPercent($value) {
		$this->vg_percent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGdPercent($value) {
		$this->gd_percent = $value;
		return $this;
	}



}