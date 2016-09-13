<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DirectoryCurrencyRate
 */
class DirectoryCurrencyRate extends Model
{
    protected $table = 'directory_currency_rate';

    public $timestamps = false;

    protected $fillable = [
        'currency_from',
        'currency_to',
        'rate'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCurrencyFrom() {
		return $this->currency_from;
	}

	/**
	 * @return mixed
	 */
	public function getCurrencyTo() {
		return $this->currency_to;
	}

	/**
	 * @return mixed
	 */
	public function getRate() {
		return $this->rate;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setCurrencyFrom($value) {
		$this->currency_from = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCurrencyTo($value) {
		$this->currency_to = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRate($value) {
		$this->rate = $value;
		return $this;
	}



}