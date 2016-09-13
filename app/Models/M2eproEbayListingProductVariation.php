<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayListingProductVariation
 */
class M2eproEbayListingProductVariation extends Model
{
    protected $table = 'm2epro_ebay_listing_product_variation';

    protected $primaryKey = 'listing_product_variation_id';

	public $timestamps = false;

    protected $fillable = [
        'add',
        'delete',
        'online_price',
        'online_qty',
        'online_qty_sold',
        'status'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAdd() {
		return $this->add;
	}

	/**
	 * @return mixed
	 */
	public function getDelete() {
		return $this->delete;
	}

	/**
	 * @return mixed
	 */
	public function getOnlinePrice() {
		return $this->online_price;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineQty() {
		return $this->online_qty;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineQtySold() {
		return $this->online_qty_sold;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdd($value) {
		$this->add = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDelete($value) {
		$this->delete = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlinePrice($value) {
		$this->online_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineQty($value) {
		$this->online_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineQtySold($value) {
		$this->online_qty_sold = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}



}