<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DataflowSession
 */
class DataflowSession extends Model
{
    protected $table = 'dataflow_session';

    protected $primaryKey = 'session_id';

	public $timestamps = false;

    protected $fillable = [
        'user_id',
        'created_date',
        'file',
        'type',
        'direction',
        'comment'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getUserId() {
		return $this->user_id;
	}

	/**
	 * @return mixed
	 */
	public function getCreatedDate() {
		return $this->created_date;
	}

	/**
	 * @return mixed
	 */
	public function getFile() {
		return $this->file;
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
	public function getDirection() {
		return $this->direction;
	}

	/**
	 * @return mixed
	 */
	public function getComment() {
		return $this->comment;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setUserId($value) {
		$this->user_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreatedDate($value) {
		$this->created_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFile($value) {
		$this->file = $value;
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
	public function setDirection($value) {
		$this->direction = $value;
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



}