<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class LogUrl
 */
class LogUrl extends Model
{
    protected $table = 'log_url';

    protected $primaryKey = 'url_id';

	public $timestamps = false;

    protected $fillable = [
        'visitor_id',
        'visit_time'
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
	public function getVisitTime() {
		return $this->visit_time;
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
	public function setVisitTime($value) {
		$this->visit_time = $value;
		return $this;
	}



}