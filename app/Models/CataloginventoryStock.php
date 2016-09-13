<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CataloginventoryStock
 */
class CataloginventoryStock extends Model
{
    protected $table = 'cataloginventory_stock';

    protected $primaryKey = 'stock_id';

	public $timestamps = false;

    protected $fillable = [
        'stock_name'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getStockName() {
		return $this->stock_name;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setStockName($value) {
		$this->stock_name = $value;
		return $this;
	}



}