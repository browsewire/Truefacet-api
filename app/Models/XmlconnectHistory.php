<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class XmlconnectHistory
 */
class XmlconnectHistory extends Model
{
    protected $table = 'xmlconnect_history';

    protected $primaryKey = 'history_id';

	public $timestamps = true;

    protected $fillable = [
        'application_id',
        'store_id',
        'params',
        'title',
        'activation_key',
        'name',
        'code'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getApplicationId() {
		return $this->application_id;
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
	public function getParams() {
		return $this->params;
	}

	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @return mixed
	 */
	public function getActivationKey() {
		return $this->activation_key;
	}

	/**
	 * @return mixed
	 */
	public function getName() {
		return $this->name;
	}

	/**
	 * @return mixed
	 */
	public function getCode() {
		return $this->code;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setApplicationId($value) {
		$this->application_id = $value;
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
	public function setParams($value) {
		$this->params = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTitle($value) {
		$this->title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setActivationKey($value) {
		$this->activation_key = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setName($value) {
		$this->name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCode($value) {
		$this->code = $value;
		return $this;
	}



}