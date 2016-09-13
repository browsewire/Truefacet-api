<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ReportComparedProductIndex
 */
class ReportComparedProductIndex extends Model
{
    protected $table = 'report_compared_product_index';

    protected $primaryKey = 'index_id';

	public $timestamps = true;

    protected $fillable = [
        'visitor_id',
        'customer_id',
        'product_id',
        'store_id',
        'added_at'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getVisitorId() {
		return $this->visitor_id;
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
	public function getAddedAt() {
		return $this->added_at;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setVisitorId($value) {
		$this->visitor_id = $value;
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
	public function setAddedAt($value) {
		$this->added_at = $value;
		return $this;
	}



}