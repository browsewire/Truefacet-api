<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Deletedproduct
 */
class Deletedproduct extends Model
{
    protected $table = 'deletedproduct';

    public $timestamps = false;

    protected $fillable = [
        'user_emailid',
        'sku',
        'ebay_itemid',
        'ebay_sku',
        'ebay_relistparentid'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getUserEmailid() {
		return $this->user_emailid;
	}

	/**
	 * @return mixed
	 */
	public function getSku() {
		return $this->sku;
	}

	/**
	 * @return mixed
	 */
	public function getEbayItemid() {
		return $this->ebay_itemid;
	}

	/**
	 * @return mixed
	 */
	public function getEbaySku() {
		return $this->ebay_sku;
	}

	/**
	 * @return mixed
	 */
	public function getEbayRelistparentid() {
		return $this->ebay_relistparentid;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setUserEmailid($value) {
		$this->user_emailid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSku($value) {
		$this->sku = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEbayItemid($value) {
		$this->ebay_itemid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEbaySku($value) {
		$this->ebay_sku = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEbayRelistparentid($value) {
		$this->ebay_relistparentid = $value;
		return $this;
	}



}