<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ShippingTablerate
 */
class ShippingTablerate extends Model
{
    protected $table = 'shipping_tablerate';

    protected $primaryKey = 'pk';

	public $timestamps = false;

    protected $fillable = [
        'website_id',
        'dest_country_id',
        'dest_region_id',
        'dest_zip',
        'condition_name',
        'condition_value',
        'price',
        'cost'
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
	public function getDestCountryId() {
		return $this->dest_country_id;
	}

	/**
	 * @return mixed
	 */
	public function getDestRegionId() {
		return $this->dest_region_id;
	}

	/**
	 * @return mixed
	 */
	public function getDestZip() {
		return $this->dest_zip;
	}

	/**
	 * @return mixed
	 */
	public function getConditionName() {
		return $this->condition_name;
	}

	/**
	 * @return mixed
	 */
	public function getConditionValue() {
		return $this->condition_value;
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
	public function getCost() {
		return $this->cost;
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
	public function setDestCountryId($value) {
		$this->dest_country_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDestRegionId($value) {
		$this->dest_region_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDestZip($value) {
		$this->dest_zip = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConditionName($value) {
		$this->condition_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConditionValue($value) {
		$this->condition_value = $value;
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
	public function setCost($value) {
		$this->cost = $value;
		return $this;
	}



}