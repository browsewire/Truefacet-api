<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesRecurringProfileOrder
 */
class SalesRecurringProfileOrder extends Model
{
    protected $table = 'sales_recurring_profile_order';

    protected $primaryKey = 'link_id';

	public $timestamps = false;

    protected $fillable = [
        'profile_id',
        'order_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getProfileId() {
		return $this->profile_id;
	}

	/**
	 * @return mixed
	 */
	public function getOrderId() {
		return $this->order_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setProfileId($value) {
		$this->profile_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrderId($value) {
		$this->order_id = $value;
		return $this;
	}



}