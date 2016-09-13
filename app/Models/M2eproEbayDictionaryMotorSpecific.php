<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayDictionaryMotorSpecific
 */
class M2eproEbayDictionaryMotorSpecific extends Model
{
    protected $table = 'm2epro_ebay_dictionary_motor_specific';

    public $timestamps = false;

    protected $fillable = [
        'epid',
        'product_type',
        'make',
        'model',
        'year',
        'trim',
        'engine',
        'submodel'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEpid() {
		return $this->epid;
	}

	/**
	 * @return mixed
	 */
	public function getProductType() {
		return $this->product_type;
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
	public function getYear() {
		return $this->year;
	}

	/**
	 * @return mixed
	 */
	public function getTrim() {
		return $this->trim;
	}

	/**
	 * @return mixed
	 */
	public function getEngine() {
		return $this->engine;
	}

	/**
	 * @return mixed
	 */
	public function getSubmodel() {
		return $this->submodel;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEpid($value) {
		$this->epid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductType($value) {
		$this->product_type = $value;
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
	public function setYear($value) {
		$this->year = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTrim($value) {
		$this->trim = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubmodel($value) {
		$this->submodel = $value;
		return $this;
	}



}