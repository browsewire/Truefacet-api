<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreVariableValue
 */
class CoreVariableValue extends Model
{
    protected $table = 'core_variable_value';

    protected $primaryKey = 'value_id';

	public $timestamps = false;

    protected $fillable = [
        'variable_id',
        'store_id',
        'plain_value',
        'html_value'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getVariableId() {
		return $this->variable_id;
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
	public function getPlainValue() {
		return $this->plain_value;
	}

	/**
	 * @return mixed
	 */
	public function getHtmlValue() {
		return $this->html_value;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setVariableId($value) {
		$this->variable_id = $value;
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
	public function setPlainValue($value) {
		$this->plain_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHtmlValue($value) {
		$this->html_value = $value;
		return $this;
	}



}