<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UnbxdFieldConf
 */
class UnbxdFieldConf extends Model
{
    protected $table = 'unbxd_field_conf';

    public $timestamps = false;

    protected $fillable = [
        'website_id',
        'field_name',
        'datatype',
        'autosuggest',
        'featured_field',
        'multivalued',
        'displayed'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getWebsiteId() {
		return $this->website_id;
	}

	/**
	 * @return mixed
	 */
	public function getFieldName() {
		return $this->field_name;
	}

	/**
	 * @return mixed
	 */
	public function getDatatype() {
		return $this->datatype;
	}

	/**
	 * @return mixed
	 */
	public function getAutosuggest() {
		return $this->autosuggest;
	}

	/**
	 * @return mixed
	 */
	public function getFeaturedField() {
		return $this->featured_field;
	}

	/**
	 * @return mixed
	 */
	public function getMultivalued() {
		return $this->multivalued;
	}

	/**
	 * @return mixed
	 */
	public function getDisplayed() {
		return $this->displayed;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setWebsiteId($value) {
		$this->website_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFieldName($value) {
		$this->field_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDatatype($value) {
		$this->datatype = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAutosuggest($value) {
		$this->autosuggest = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFeaturedField($value) {
		$this->featured_field = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMultivalued($value) {
		$this->multivalued = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDisplayed($value) {
		$this->displayed = $value;
		return $this;
	}



}