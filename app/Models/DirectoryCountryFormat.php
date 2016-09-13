<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DirectoryCountryFormat
 */
class DirectoryCountryFormat extends Model
{
    protected $table = 'directory_country_format';

    protected $primaryKey = 'country_format_id';

	public $timestamps = false;

    protected $fillable = [
        'country_id',
        'type',
        'format'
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
	public function getType() {
		return $this->type;
	}

	/**
	 * @return mixed
	 */
	public function getFormat() {
		return $this->format;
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
	public function setType($value) {
		$this->type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFormat($value) {
		$this->format = $value;
		return $this;
	}



}