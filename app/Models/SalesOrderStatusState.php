<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesOrderStatusState
 */
class SalesOrderStatusState extends Model
{
    protected $table = 'sales_order_status_state';

    public $timestamps = false;

    protected $fillable = [
        'status',
        'state',
        'is_default'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
	}

	/**
	 * @return mixed
	 */
	public function getState() {
		return $this->state;
	}

	/**
	 * @return mixed
	 */
	public function getIsDefault() {
		return $this->is_default;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setState($value) {
		$this->state = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsDefault($value) {
		$this->is_default = $value;
		return $this;
	}



}