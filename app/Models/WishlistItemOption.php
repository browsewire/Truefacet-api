<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class WishlistItemOption
 */
class WishlistItemOption extends Model
{
    protected $table = 'wishlist_item_option';

    protected $primaryKey = 'option_id';

	public $timestamps = false;

    protected $fillable = [
        'wishlist_item_id',
        'product_id',
        'code',
        'value'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getWishlistItemId() {
		return $this->wishlist_item_id;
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
	public function getCode() {
		return $this->code;
	}

	/**
	 * @return mixed
	 */
	public function getValue() {
		return $this->value;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setWishlistItemId($value) {
		$this->wishlist_item_id = $value;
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
	public function setCode($value) {
		$this->code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValue($value) {
		$this->value = $value;
		return $this;
	}



}