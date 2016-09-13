<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SellerTypeTracking
 */
class SellerTypeTracking extends Model
{
    protected $table = 'seller_type_tracking';

    public $timestamps = true;

    protected $fillable = [
        'customer_id',
        'vendor_type',
        'status'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCustomerId() {
		return $this->customer_id;
	}

	/**
	 * @return mixed
	 */
	public function getVendorType() {
		return $this->vendor_type;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerId($value) {
		$this->customer_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVendorType($value) {
		$this->vendor_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}



}