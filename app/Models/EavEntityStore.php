<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavEntityStore
 */
class EavEntityStore extends Model
{
    protected $table = 'eav_entity_store';

    protected $primaryKey = 'entity_store_id';

	public $timestamps = false;

    protected $fillable = [
        'entity_type_id',
        'store_id',
        'increment_prefix',
        'increment_last_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEntityTypeId() {
		return $this->entity_type_id;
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
	public function getIncrementPrefix() {
		return $this->increment_prefix;
	}

	/**
	 * @return mixed
	 */
	public function getIncrementLastId() {
		return $this->increment_last_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityTypeId($value) {
		$this->entity_type_id = $value;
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
	public function setIncrementPrefix($value) {
		$this->increment_prefix = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIncrementLastId($value) {
		$this->increment_last_id = $value;
		return $this;
	}



}