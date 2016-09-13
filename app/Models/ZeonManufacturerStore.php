<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ZeonManufacturerStore
 */
class ZeonManufacturerStore extends Model
{
    protected $table = 'zeon_manufacturer_store';

    public $timestamps = false;

    protected $fillable = [
        'manufacturer_id',
        'store_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getManufacturerId() {
		return $this->manufacturer_id;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setManufacturerId($value) {
		$this->manufacturer_id = $value;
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



}