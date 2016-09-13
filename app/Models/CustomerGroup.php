<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerGroup
 */
class CustomerGroup extends Model
{
    protected $table = 'customer_group';

    protected $primaryKey = 'customer_group_id';

	public $timestamps = false;

    protected $fillable = [
        'customer_group_code',
        'tax_class_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCustomerGroupCode() {
		return $this->customer_group_code;
	}

	/**
	 * @return mixed
	 */
	public function getTaxClassId() {
		return $this->tax_class_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerGroupCode($value) {
		$this->customer_group_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxClassId($value) {
		$this->tax_class_id = $value;
		return $this;
	}



}