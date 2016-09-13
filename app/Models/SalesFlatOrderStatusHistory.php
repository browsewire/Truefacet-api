<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatOrderStatusHistory
 */
class SalesFlatOrderStatusHistory extends Model
{
    protected $table = 'sales_flat_order_status_history';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'parent_id',
        'is_customer_notified',
        'is_visible_on_front',
        'comment',
        'status',
        'entity_name'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getParentId() {
		return $this->parent_id;
	}

	/**
	 * @return mixed
	 */
	public function getIsCustomerNotified() {
		return $this->is_customer_notified;
	}

	/**
	 * @return mixed
	 */
	public function getIsVisibleOnFront() {
		return $this->is_visible_on_front;
	}

	/**
	 * @return mixed
	 */
	public function getComment() {
		return $this->comment;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
	}

	/**
	 * @return mixed
	 */
	public function getEntityName() {
		return $this->entity_name;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setParentId($value) {
		$this->parent_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsCustomerNotified($value) {
		$this->is_customer_notified = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsVisibleOnFront($value) {
		$this->is_visible_on_front = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setComment($value) {
		$this->comment = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityName($value) {
		$this->entity_name = $value;
		return $this;
	}



}