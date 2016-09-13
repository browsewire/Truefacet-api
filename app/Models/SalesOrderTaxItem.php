<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesOrderTaxItem
 */
class SalesOrderTaxItem extends Model
{
    protected $table = 'sales_order_tax_item';

    protected $primaryKey = 'tax_item_id';

	public $timestamps = false;

    protected $fillable = [
        'tax_id',
        'item_id',
        'tax_percent'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTaxId() {
		return $this->tax_id;
	}

	/**
	 * @return mixed
	 */
	public function getItemId() {
		return $this->item_id;
	}

	/**
	 * @return mixed
	 */
	public function getTaxPercent() {
		return $this->tax_percent;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxId($value) {
		$this->tax_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setItemId($value) {
		$this->item_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxPercent($value) {
		$this->tax_percent = $value;
		return $this;
	}



}