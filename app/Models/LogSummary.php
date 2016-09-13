<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class LogSummary
 */
class LogSummary extends Model
{
    protected $table = 'log_summary';

    protected $primaryKey = 'summary_id';

	public $timestamps = false;

    protected $fillable = [
        'store_id',
        'type_id',
        'visitor_count',
        'customer_count',
        'add_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getTypeId() {
		return $this->type_id;
	}

	/**
	 * @return mixed
	 */
	public function getVisitorCount() {
		return $this->visitor_count;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerCount() {
		return $this->customer_count;
	}

	/**
	 * @return mixed
	 */
	public function getAddDate() {
		return $this->add_date;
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
	public function setTypeId($value) {
		$this->type_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVisitorCount($value) {
		$this->visitor_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerCount($value) {
		$this->customer_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAddDate($value) {
		$this->add_date = $value;
		return $this;
	}



}