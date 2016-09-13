<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproAmazonProcessedInventory
 */
class M2eproAmazonProcessedInventory extends Model
{
    protected $table = 'm2epro_amazon_processed_inventory';

    public $timestamps = false;

    protected $fillable = [
        'hash',
        'sku'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getHash() {
		return $this->hash;
	}

	/**
	 * @return mixed
	 */
	public function getSku() {
		return $this->sku;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setHash($value) {
		$this->hash = $value;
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



}