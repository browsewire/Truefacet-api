<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TagRelation
 */
class TagRelation extends Model
{
    protected $table = 'tag_relation';

    protected $primaryKey = 'tag_relation_id';

	public $timestamps = true;

    protected $fillable = [
        'tag_id',
        'customer_id',
        'product_id',
        'store_id',
        'active'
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
	public function getCustomerId() {
		return $this->customer_id;
	}

	/**
	 * @return mixed
	 */
	public function getProductId() {
		return $this->product_id;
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
	public function getActive() {
		return $this->active;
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
	public function setCustomerId($value) {
		$this->customer_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductId($value) {
		$this->product_id = $value;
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
	public function setActive($value) {
		$this->active = $value;
		return $this;
	}



}