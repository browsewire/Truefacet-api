<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ReportViewedProductAggregatedMonthly
 */
class ReportViewedProductAggregatedMonthly extends Model
{
    protected $table = 'report_viewed_product_aggregated_monthly';

    public $timestamps = false;

    protected $fillable = [
        'period',
        'store_id',
        'product_id',
        'product_name',
        'product_price',
        'views_num',
        'rating_pos'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getPeriod() {
		return $this->period;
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
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getProductName() {
		return $this->product_name;
	}

	/**
	 * @return mixed
	 */
	public function getProductPrice() {
		return $this->product_price;
	}

	/**
	 * @return mixed
	 */
	public function getViewsNum() {
		return $this->views_num;
	}

	/**
	 * @return mixed
	 */
	public function getRatingPos() {
		return $this->rating_pos;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setPeriod($value) {
		$this->period = $value;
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
	public function setProductId($value) {
		$this->product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductName($value) {
		$this->product_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductPrice($value) {
		$this->product_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setViewsNum($value) {
		$this->views_num = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRatingPos($value) {
		$this->rating_pos = $value;
		return $this;
	}



}