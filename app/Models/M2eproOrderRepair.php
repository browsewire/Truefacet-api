<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproOrderRepair
 */
class M2eproOrderRepair extends Model
{
    protected $table = 'm2epro_order_repair';

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'input_data',
        'output_data',
        'type',
        'hash',
        'component',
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
	public function getInputData() {
		return $this->input_data;
	}

	/**
	 * @return mixed
	 */
	public function getOutputData() {
		return $this->output_data;
	}

	/**
	 * @return mixed
	 */
	public function getType() {
		return $this->type;
	}

	/**
	 * @return mixed
	 */
	public function getHash() {
		return $this->hash;
	}

	/**
	 * @return mixed
	 */
	public function getComponent() {
		return $this->component;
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
	public function setInputData($value) {
		$this->input_data = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOutputData($value) {
		$this->output_data = $value;
		return $this;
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
	public function setHash($value) {
		$this->hash = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setComponent($value) {
		$this->component = $value;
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