<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Review
 */
class Review extends Model
{
    protected $table = 'review';

    protected $primaryKey = 'review_id';

	public $timestamps = true;

    protected $fillable = [
        'entity_id',
        'entity_pk_value',
        'status_id'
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
	public function getEntityPkValue() {
		return $this->entity_pk_value;
	}

	/**
	 * @return mixed
	 */
	public function getStatusId() {
		return $this->status_id;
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
	public function setEntityPkValue($value) {
		$this->entity_pk_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStatusId($value) {
		$this->status_id = $value;
		return $this;
	}



}