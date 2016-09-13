<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TagSummary
 */
class TagSummary extends Model
{
    protected $table = 'tag_summary';

    public $timestamps = false;

    protected $fillable = [
        'tag_id',
        'store_id',
        'customers',
        'products',
        'uses',
        'historical_uses',
        'popularity',
        'base_popularity'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTagId() {
		return $this->tag_id;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getCustomers() {
		return $this->customers;
	}

	/**
	 * @return mixed
	 */
	public function getProducts() {
		return $this->products;
	}

	/**
	 * @return mixed
	 */
	public function getUses() {
		return $this->uses;
	}

	/**
	 * @return mixed
	 */
	public function getHistoricalUses() {
		return $this->historical_uses;
	}

	/**
	 * @return mixed
	 */
	public function getPopularity() {
		return $this->popularity;
	}

	/**
	 * @return mixed
	 */
	public function getBasePopularity() {
		return $this->base_popularity;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTagId($value) {
		$this->tag_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomers($value) {
		$this->customers = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProducts($value) {
		$this->products = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUses($value) {
		$this->uses = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHistoricalUses($value) {
		$this->historical_uses = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPopularity($value) {
		$this->popularity = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBasePopularity($value) {
		$this->base_popularity = $value;
		return $this;
	}



}