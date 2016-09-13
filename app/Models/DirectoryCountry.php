<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DirectoryCountry
 */
class DirectoryCountry extends Model
{
    protected $table = 'directory_country';

    protected $primaryKey = 'country_id';

	public $timestamps = false;

    protected $fillable = [
        'iso2_code',
        'iso3_code'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getIso2Code() {
		return $this->iso2_code;
	}

	/**
	 * @return mixed
	 */
	public function getIso3Code() {
		return $this->iso3_code;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setIso2Code($value) {
		$this->iso2_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIso3Code($value) {
		$this->iso3_code = $value;
		return $this;
	}



}