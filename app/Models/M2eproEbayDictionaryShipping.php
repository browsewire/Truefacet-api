<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayDictionaryShipping
 */
class M2eproEbayDictionaryShipping extends Model
{
    protected $table = 'm2epro_ebay_dictionary_shipping';

    public $timestamps = false;

    protected $fillable = [
        'marketplace_id',
        'ebay_id',
        'title',
        'category',
        'is_flat',
        'is_calculated',
        'is_international',
        'data'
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
	public function getEbayId() {
		return $this->ebay_id;
	}

	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @return mixed
	 */
	public function getCategory() {
		return $this->category;
	}

	/**
	 * @return mixed
	 */
	public function getIsFlat() {
		return $this->is_flat;
	}

	/**
	 * @return mixed
	 */
	public function getIsCalculated() {
		return $this->is_calculated;
	}

	/**
	 * @return mixed
	 */
	public function getIsInternational() {
		return $this->is_international;
	}

	/**
	 * @return mixed
	 */
	public function getData() {
		return $this->data;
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
	public function setEbayId($value) {
		$this->ebay_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTitle($value) {
		$this->title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategory($value) {
		$this->category = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsFlat($value) {
		$this->is_flat = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsCalculated($value) {
		$this->is_calculated = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsInternational($value) {
		$this->is_international = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setData($value) {
		$this->data = $value;
		return $this;
	}



}