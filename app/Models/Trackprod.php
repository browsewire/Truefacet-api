<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Trackprod
 */
class Trackprod extends Model
{
    protected $table = 'trackprod';

    protected $primaryKey = 'trackprod_id';

	public $timestamps = false;

    protected $fillable = [
        'vendor_id',
        'vendor_email',
        'date',
        'num_disable',
        'num_enable',
        'num_in_stock',
        'num_out_of_stock',
        'qty'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getVendorId() {
		return $this->vendor_id;
	}

	/**
	 * @return mixed
	 */
	public function getVendorEmail() {
		return $this->vendor_email;
	}

	/**
	 * @return mixed
	 */
	public function getDate() {
		return $this->date;
	}

	/**
	 * @return mixed
	 */
	public function getNumDisable() {
		return $this->num_disable;
	}

	/**
	 * @return mixed
	 */
	public function getNumEnable() {
		return $this->num_enable;
	}

	/**
	 * @return mixed
	 */
	public function getNumInStock() {
		return $this->num_in_stock;
	}

	/**
	 * @return mixed
	 */
	public function getNumOutOfStock() {
		return $this->num_out_of_stock;
	}

	/**
	 * @return mixed
	 */
	public function getQty() {
		return $this->qty;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setVendorId($value) {
		$this->vendor_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVendorEmail($value) {
		$this->vendor_email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDate($value) {
		$this->date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNumDisable($value) {
		$this->num_disable = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNumEnable($value) {
		$this->num_enable = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNumInStock($value) {
		$this->num_in_stock = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNumOutOfStock($value) {
		$this->num_out_of_stock = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQty($value) {
		$this->qty = $value;
		return $this;
	}



}