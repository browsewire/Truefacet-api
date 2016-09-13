<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DataflowImportData
 */
class DataflowImportData extends Model
{
    protected $table = 'dataflow_import_data';

    protected $primaryKey = 'import_id';

	public $timestamps = false;

    protected $fillable = [
        'session_id',
        'serial_number',
        'value',
        'status'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getSessionId() {
		return $this->session_id;
	}

	/**
	 * @return mixed
	 */
	public function getSerialNumber() {
		return $this->serial_number;
	}

	/**
	 * @return mixed
	 */
	public function getValue() {
		return $this->value;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setSessionId($value) {
		$this->session_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSerialNumber($value) {
		$this->serial_number = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}



}