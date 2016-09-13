<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class IndexEvent
 */
class IndexEvent extends Model
{
    protected $table = 'index_event';

    protected $primaryKey = 'event_id';

	public $timestamps = true;

    protected $fillable = [
        'type',
        'entity',
        'entity_pk',
        'old_data',
        'new_data'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getType() {
		return $this->type;
	}

	/**
	 * @return mixed
	 */
	public function getEntity() {
		return $this->entity;
	}

	/**
	 * @return mixed
	 */
	public function getEntityPk() {
		return $this->entity_pk;
	}

	/**
	 * @return mixed
	 */
	public function getOldData() {
		return $this->old_data;
	}

	/**
	 * @return mixed
	 */
	public function getNewData() {
		return $this->new_data;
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
	public function setEntity($value) {
		$this->entity = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityPk($value) {
		$this->entity_pk = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOldData($value) {
		$this->old_data = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNewData($value) {
		$this->new_data = $value;
		return $this;
	}



}