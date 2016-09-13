<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreTranslate
 */
class CoreTranslate extends Model
{
    protected $table = 'core_translate';

    protected $primaryKey = 'key_id';

	public $timestamps = false;

    protected $fillable = [
        'string',
        'store_id',
        'translate',
        'locale',
        'crc_string'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getString() {
		return $this->string;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getTranslate() {
		return $this->translate;
	}

	/**
	 * @return mixed
	 */
	public function getLocale() {
		return $this->locale;
	}

	/**
	 * @return mixed
	 */
	public function getCrcString() {
		return $this->crc_string;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setString($value) {
		$this->string = $value;
		return $this;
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
	public function setTranslate($value) {
		$this->translate = $value;
		return $this;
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
	public function setCrcString($value) {
		$this->crc_string = $value;
		return $this;
	}



}