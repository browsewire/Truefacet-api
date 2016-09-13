<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesOrderStatus
 */
class SalesOrderStatus extends Model
{
    protected $table = 'sales_order_status';

    protected $primaryKey = 'status';

	public $timestamps = false;

    protected $fillable = [
        'label'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getLabel() {
		return $this->label;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setLabel($value) {
		$this->label = $value;
		return $this;
	}



}