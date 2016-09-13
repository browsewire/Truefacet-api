<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DataflowBatchExport
 */
class DataflowBatchExport extends Model
{
    protected $table = 'dataflow_batch_export';

    protected $primaryKey = 'batch_export_id';

	public $timestamps = false;

    protected $fillable = [
        'batch_id',
        'batch_data',
        'status'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getBatchId() {
		return $this->batch_id;
	}

	/**
	 * @return mixed
	 */
	public function getBatchData() {
		return $this->batch_data;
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
	public function setBatchId($value) {
		$this->batch_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBatchData($value) {
		$this->batch_data = $value;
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