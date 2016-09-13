<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AmShopbyRange
 */
class AmShopbyRange extends Model
{
    protected $table = 'am_shopby_range';

    protected $primaryKey = 'range_id';

	public $timestamps = false;

    protected $fillable = [
        'price_frm',
        'price_to'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getPriceFrm() {
		return $this->price_frm;
	}

	/**
	 * @return mixed
	 */
	public function getPriceTo() {
		return $this->price_to;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceFrm($value) {
		$this->price_frm = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceTo($value) {
		$this->price_to = $value;
		return $this;
	}



}