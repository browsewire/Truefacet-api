<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Wishlist
 */
class Wishlist extends Model
{
    protected $table = 'wishlist';

    protected $primaryKey = 'wishlist_id';

	public $timestamps = true;

    protected $fillable = [
        'customer_id',
        'shared',
        'sharing_code'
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
	public function getShared() {
		return $this->shared;
	}

	/**
	 * @return mixed
	 */
	public function getSharingCode() {
		return $this->sharing_code;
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
	public function setShared($value) {
		$this->shared = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSharingCode($value) {
		$this->sharing_code = $value;
		return $this;
	}



}