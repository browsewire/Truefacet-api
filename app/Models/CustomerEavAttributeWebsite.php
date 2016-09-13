<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerEavAttributeWebsite
 */
class CustomerEavAttributeWebsite extends Model
{
    protected $table = 'customer_eav_attribute_website';

    public $timestamps = false;

    protected $fillable = [
        'attribute_id',
        'website_id',
        'is_visible',
        'is_required',
        'default_value',
        'multiline_count'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAttributeId() {
		return $this->attribute_id;
	}

	/**
	 * @return mixed
	 */
	public function getWebsiteId() {
		return $this->website_id;
	}

	/**
	 * @return mixed
	 */
	public function getIsVisible() {
		return $this->is_visible;
	}

	/**
	 * @return mixed
	 */
	public function getIsRequired() {
		return $this->is_required;
	}

	/**
	 * @return mixed
	 */
	public function getDefaultValue() {
		return $this->default_value;
	}

	/**
	 * @return mixed
	 */
	public function getMultilineCount() {
		return $this->multiline_count;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setAttributeId($value) {
		$this->attribute_id = $value;
		return $this;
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
	public function setIsVisible($value) {
		$this->is_visible = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsRequired($value) {
		$this->is_required = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDefaultValue($value) {
		$this->default_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMultilineCount($value) {
		$this->multiline_count = $value;
		return $this;
	}



}