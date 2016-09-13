<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ReportEventTypes
 */
class ReportEventTypes extends Model
{
    protected $table = 'report_event_types';

    protected $primaryKey = 'event_type_id';

	public $timestamps = false;

    protected $fillable = [
        'event_name',
        'customer_login'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEventName() {
		return $this->event_name;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerLogin() {
		return $this->customer_login;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEventName($value) {
		$this->event_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerLogin($value) {
		$this->customer_login = $value;
		return $this;
	}



}