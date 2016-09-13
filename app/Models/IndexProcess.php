<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class IndexProcess
 */
class IndexProcess extends Model
{
    protected $table = 'index_process';

    protected $primaryKey = 'process_id';

	public $timestamps = true;

    protected $fillable = [
        'indexer_code',
        'status',
        'started_at',
        'ended_at',
        'mode'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getIndexerCode() {
		return $this->indexer_code;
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
	public function getStartedAt() {
		return $this->started_at;
	}

	/**
	 * @return mixed
	 */
	public function getEndedAt() {
		return $this->ended_at;
	}

	/**
	 * @return mixed
	 */
	public function getMode() {
		return $this->mode;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setIndexerCode($value) {
		$this->indexer_code = $value;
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
	public function setStartedAt($value) {
		$this->started_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEndedAt($value) {
		$this->ended_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMode($value) {
		$this->mode = $value;
		return $this;
	}



}