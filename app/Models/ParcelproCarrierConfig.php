<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ParcelproCarrierConfig
 */
class ParcelproCarrierConfig extends Model
{
    protected $table = 'parcelpro_carrier_config';

    protected $primaryKey = 'index_id';

	public $timestamps = false;

    protected $fillable = [
        'carrier',
        'config_type',
        'config_key',
        'config_value',
        'apply_to'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCarrier() {
		return $this->carrier;
	}

	/**
	 * @return mixed
	 */
	public function getConfigType() {
		return $this->config_type;
	}

	/**
	 * @return mixed
	 */
	public function getConfigKey() {
		return $this->config_key;
	}

	/**
	 * @return mixed
	 */
	public function getConfigValue() {
		return $this->config_value;
	}

	/**
	 * @return mixed
	 */
	public function getApplyTo() {
		return $this->apply_to;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setCarrier($value) {
		$this->carrier = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConfigType($value) {
		$this->config_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConfigKey($value) {
		$this->config_key = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConfigValue($value) {
		$this->config_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setApplyTo($value) {
		$this->apply_to = $value;
		return $this;
	}



}