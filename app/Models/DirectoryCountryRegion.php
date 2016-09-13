<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DirectoryCountryRegion
 */
class DirectoryCountryRegion extends Model
{
    protected $table = 'directory_country_region';

    protected $primaryKey = 'region_id';

	public $timestamps = false;

    protected $fillable = [
        'country_id',
        'code',
        'default_name'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCountryId() {
		return $this->country_id;
	}

	/**
	 * @return mixed
	 */
	public function getCode() {
		return $this->code;
	}

	/**
	 * @return mixed
	 */
	public function getDefaultName() {
		return $this->default_name;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setCountryId($value) {
		$this->country_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCode($value) {
		$this->code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDefaultName($value) {
		$this->default_name = $value;
		return $this;
	}



}