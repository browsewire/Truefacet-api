<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class LogQuote
 */
class LogQuote extends Model
{
    protected $table = 'log_quote';

    protected $primaryKey = 'quote_id';

	public $timestamps = true;

    protected $fillable = [
        'visitor_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getVisitorId() {
		return $this->visitor_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setVisitorId($value) {
		$this->visitor_id = $value;
		return $this;
	}



}