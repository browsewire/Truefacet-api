<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class XmlconnectConfigData
 */
class XmlconnectConfigData extends Model
{
    protected $table = 'xmlconnect_config_data';

    public $timestamps = false;

    protected $fillable = [
        'application_id',
        'category',
        'path',
        'value'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getApplicationId() {
		return $this->application_id;
	}

	/**
	 * @return mixed
	 */
	public function getCategory() {
		return $this->category;
	}

	/**
	 * @return mixed
	 */
	public function getPath() {
		return $this->path;
	}

	/**
	 * @return mixed
	 */
	public function getValue() {
		return $this->value;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setApplicationId($value) {
		$this->application_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategory($value) {
		$this->category = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPath($value) {
		$this->path = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValue($value) {
		$this->value = $value;
		return $this;
	}



}