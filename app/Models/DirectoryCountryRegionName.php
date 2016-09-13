<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DirectoryCountryRegionName
 */
class DirectoryCountryRegionName extends Model
{
    protected $table = 'directory_country_region_name';

    public $timestamps = false;

    protected $fillable = [
        'locale',
        'region_id',
        'name'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getLocale() {
		return $this->locale;
	}

	/**
	 * @return mixed
	 */
	public function getRegionId() {
		return $this->region_id;
	}

	/**
	 * @return mixed
	 */
	public function getName() {
		return $this->name;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setLocale($value) {
		$this->locale = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRegionId($value) {
		$this->region_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setName($value) {
		$this->name = $value;
		return $this;
	}



}