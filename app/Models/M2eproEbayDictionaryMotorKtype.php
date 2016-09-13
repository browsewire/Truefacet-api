<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayDictionaryMotorKtype
 */
class M2eproEbayDictionaryMotorKtype extends Model
{
    protected $table = 'm2epro_ebay_dictionary_motor_ktype';

    public $timestamps = false;

    protected $fillable = [
        'marketplace_id',
        'ktype',
        'make',
        'model',
        'variant',
        'body_style',
        'type',
        'from_year',
        'to_year',
        'engine'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getMarketplaceId() {
		return $this->marketplace_id;
	}

	/**
	 * @return mixed
	 */
	public function getKtype() {
		return $this->ktype;
	}

	/**
	 * @return mixed
	 */
	public function getMake() {
		return $this->make;
	}

	/**
	 * @return mixed
	 */
	public function getModel() {
		return $this->model;
	}

	/**
	 * @return mixed
	 */
	public function getVariant() {
		return $this->variant;
	}

	/**
	 * @return mixed
	 */
	public function getBodyStyle() {
		return $this->body_style;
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
	public function getFromYear() {
		return $this->from_year;
	}

	/**
	 * @return mixed
	 */
	public function getToYear() {
		return $this->to_year;
	}

	/**
	 * @return mixed
	 */
	public function getEngine() {
		return $this->engine;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setMarketplaceId($value) {
		$this->marketplace_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setKtype($value) {
		$this->ktype = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMake($value) {
		$this->make = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setModel($value) {
		$this->model = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVariant($value) {
		$this->variant = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBodyStyle($value) {
		$this->body_style = $value;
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
	public function setFromYear($value) {
		$this->from_year = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setToYear($value) {
		$this->to_year = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEngine($value) {
		$this->engine = $value;
		return $this;
	}



}