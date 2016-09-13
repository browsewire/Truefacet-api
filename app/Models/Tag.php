<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Tag
 */
class Tag extends Model
{
    protected $table = 'tag';

    protected $primaryKey = 'tag_id';

	public $timestamps = false;

    protected $fillable = [
        'name',
        'status',
        'first_customer_id',
        'first_store_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getName() {
		return $this->name;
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
	public function getFirstCustomerId() {
		return $this->first_customer_id;
	}

	/**
	 * @return mixed
	 */
	public function getFirstStoreId() {
		return $this->first_store_id;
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
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFirstCustomerId($value) {
		$this->first_customer_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFirstStoreId($value) {
		$this->first_store_id = $value;
		return $this;
	}



}