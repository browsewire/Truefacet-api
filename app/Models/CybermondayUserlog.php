<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CybermondayUserlog
 */
class CybermondayUserlog extends Model
{
    protected $table = 'cybermonday_userlog';

    protected $primaryKey = 'log_id';

	public $timestamps = false;

    protected $fillable = [
        'email_id',
        'result',
        'discount'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEmailId() {
		return $this->email_id;
	}

	/**
	 * @return mixed
	 */
	public function getResult() {
		return $this->result;
	}

	/**
	 * @return mixed
	 */
	public function getDiscount() {
		return $this->discount;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEmailId($value) {
		$this->email_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setResult($value) {
		$this->result = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDiscount($value) {
		$this->discount = $value;
		return $this;
	}



}