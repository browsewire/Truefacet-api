<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatQuoteShippingRate
 */
class SalesFlatQuoteShippingRate extends Model
{
    protected $table = 'sales_flat_quote_shipping_rate';

    protected $primaryKey = 'rate_id';

	public $timestamps = true;

    protected $fillable = [
        'address_id',
        'carrier',
        'carrier_title',
        'code',
        'method',
        'method_description',
        'price',
        'method_title',
        'error_message'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAddressId() {
		return $this->address_id;
	}

	/**
	 * @return mixed
	 */
	public function getCarrier() {
		return $this->carrier;
	}

	/**
	 * @return mixed
	 */
	public function getCarrierTitle() {
		return $this->carrier_title;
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
	public function getMethod() {
		return $this->method;
	}

	/**
	 * @return mixed
	 */
	public function getMethodDescription() {
		return $this->method_description;
	}

	/**
	 * @return mixed
	 */
	public function getPrice() {
		return $this->price;
	}

	/**
	 * @return mixed
	 */
	public function getMethodTitle() {
		return $this->method_title;
	}

	/**
	 * @return mixed
	 */
	public function getErrorMessage() {
		return $this->error_message;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setAddressId($value) {
		$this->address_id = $value;
		return $this;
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
	public function setCarrierTitle($value) {
		$this->carrier_title = $value;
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
	public function setMethod($value) {
		$this->method = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMethodDescription($value) {
		$this->method_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPrice($value) {
		$this->price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMethodTitle($value) {
		$this->method_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setErrorMessage($value) {
		$this->error_message = $value;
		return $this;
	}



}