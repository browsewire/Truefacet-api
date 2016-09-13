<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class MyboxWatchBrandTypes
 */
class MyboxWatchBrandTypes extends Model
{
    protected $table = 'mybox_watch_brand_types';

    public $timestamps = false;

    protected $fillable = [
        'brand',
        'brand_type',
        'type_percent'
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
	public function getBrandType() {
		return $this->brand_type;
	}

	/**
	 * @return mixed
	 */
	public function getTypePercent() {
		return $this->type_percent;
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
	public function setBrandType($value) {
		$this->brand_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTypePercent($value) {
		$this->type_percent = $value;
		return $this;
	}



}