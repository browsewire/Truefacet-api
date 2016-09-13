<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class WeeeDiscount
 */
class WeeeDiscount extends Model
{
    protected $table = 'weee_discount';

    public $timestamps = false;

    protected $fillable = [
        'entity_id',
        'website_id',
        'customer_group_id',
        'value'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEntityId() {
		return $this->entity_id;
	}

	/**
	 * @return mixed
	 */
	public function getWebsiteId() {
		return $this->website_id;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerGroupId() {
		return $this->customer_group_id;
	}

	/**
	 * @return mixed
	 */
	public function getValue() {
		return $this->value;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityId($value) {
		$this->entity_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWebsiteId($value) {
		$this->website_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerGroupId($value) {
		$this->customer_group_id = $value;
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



}