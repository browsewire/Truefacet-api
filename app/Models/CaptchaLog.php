<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CaptchaLog
 */
class CaptchaLog extends Model
{
    protected $table = 'captcha_log';

    public $timestamps = true;

    protected $fillable = [
        'type',
        'value',
        'count'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getType() {
		return $this->type;
	}

	/**
	 * @return mixed
	 */
	public function getValue() {
		return $this->value;
	}

	/**
	 * @return mixed
	 */
	public function getCount() {
		return $this->count;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setType($value) {
		$this->type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValue($value) {
		$this->value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCount($value) {
		$this->count = $value;
		return $this;
	}



}