<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ReviewStatus
 */
class ReviewStatus extends Model
{
    protected $table = 'review_status';

    protected $primaryKey = 'status_id';

	public $timestamps = false;

    protected $fillable = [
        'status_code'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getStatusCode() {
		return $this->status_code;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setStatusCode($value) {
		$this->status_code = $value;
		return $this;
	}



}