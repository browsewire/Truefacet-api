<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproProductChange
 */
class M2eproProductChange extends Model
{
    protected $table = 'm2epro_product_change';

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'store_id',
        'action',
        'attribute',
        'value_old',
        'value_new',
        'creator_type',
        'count_changes',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getAction() {
		return $this->action;
	}

	/**
	 * @return mixed
	 */
	public function getAttributeCol() {
		return $this->attribute;
	}

	/**
	 * @return mixed
	 */
	public function getValueOld() {
		return $this->value_old;
	}

	/**
	 * @return mixed
	 */
	public function getValueNew() {
		return $this->value_new;
	}

	/**
	 * @return mixed
	 */
	public function getCreatorType() {
		return $this->creator_type;
	}

	/**
	 * @return mixed
	 */
	public function getCountChanges() {
		return $this->count_changes;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateDate() {
		return $this->update_date;
	}

	/**
	 * @return mixed
	 */
	public function getCreateDate() {
		return $this->create_date;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductId($value) {
		$this->product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAction($value) {
		$this->action = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAttributeCol($value) {
		$this->attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValueOld($value) {
		$this->value_old = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValueNew($value) {
		$this->value_new = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreatorType($value) {
		$this->creator_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCountChanges($value) {
		$this->count_changes = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateDate($value) {
		$this->update_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreateDate($value) {
		$this->create_date = $value;
		return $this;
	}



}