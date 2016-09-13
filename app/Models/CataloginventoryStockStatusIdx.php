<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CataloginventoryStockStatusIdx
 */
class CataloginventoryStockStatusIdx extends Model
{
    protected $table = 'cataloginventory_stock_status_idx';

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'website_id',
        'stock_id',
        'qty',
        'stock_status'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getWebsiteId() {
		return $this->website_id;
	}

	/**
	 * @return mixed
	 */
	public function getStockId() {
		return $this->stock_id;
	}

	/**
	 * @return mixed
	 */
	public function getQty() {
		return $this->qty;
	}

	/**
	 * @return mixed
	 */
	public function getStockStatus() {
		return $this->stock_status;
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
	public function setWebsiteId($value) {
		$this->website_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStockId($value) {
		$this->stock_id = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStockStatus($value) {
		$this->stock_status = $value;
		return $this;
	}



}