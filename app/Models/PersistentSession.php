<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersistentSession
 */
class PersistentSession extends Model
{
    protected $table = 'persistent_session';

    protected $primaryKey = 'persistent_id';

	public $timestamps = true;

    protected $fillable = [
        'key',
        'customer_id',
        'website_id',
        'info'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getKey() {
		return $this->key;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerId() {
		return $this->customer_id;
	}

	/**
	 * @return mixed
	 */
	public function getWebsiteId() {
		return $this->website_id;
	}

	/**
	 * @return mixed
	 */
	public function getInfo() {
		return $this->info;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setKey($value) {
		$this->key = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerId($value) {
		$this->customer_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWebsiteId($value) {
		$this->website_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInfo($value) {
		$this->info = $value;
		return $this;
	}



}