<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class WishlistItem
 */
class WishlistItem extends Model
{
    protected $table = 'wishlist_item';

    protected $primaryKey = 'wishlist_item_id';

	public $timestamps = true;

    protected $fillable = [
        'wishlist_id',
        'product_id',
        'store_id',
        'added_at',
        'description',
        'qty'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getWishlistId() {
		return $this->wishlist_id;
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
	public function getAddedAt() {
		return $this->added_at;
	}

	/**
	 * @return mixed
	 */
	public function getDescription() {
		return $this->description;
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
	public function setWishlistId($value) {
		$this->wishlist_id = $value;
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
	public function setAddedAt($value) {
		$this->added_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDescription($value) {
		$this->description = $value;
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