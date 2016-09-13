<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoCommonApiErrors
 */
class BrontoCommonApiErrors extends Model
{
    protected $table = 'bronto_common_api_errors';

    protected $primaryKey = 'error_id';

	public $timestamps = false;

    protected $fillable = [
        'email_class',
        'object',
        'attempts',
        'last_attempt'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEmailClass() {
		return $this->email_class;
	}

	/**
	 * @return mixed
	 */
	public function getObject() {
		return $this->object;
	}

	/**
	 * @return mixed
	 */
	public function getAttempts() {
		return $this->attempts;
	}

	/**
	 * @return mixed
	 */
	public function getLastAttempt() {
		return $this->last_attempt;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEmailClass($value) {
		$this->email_class = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setObject($value) {
		$this->object = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAttempts($value) {
		$this->attempts = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLastAttempt($value) {
		$this->last_attempt = $value;
		return $this;
	}



}