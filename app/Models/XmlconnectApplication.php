<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class XmlconnectApplication
 */
class XmlconnectApplication extends Model
{
    protected $table = 'xmlconnect_application';

    protected $primaryKey = 'application_id';

	public $timestamps = true;

    protected $fillable = [
        'name',
        'code',
        'type',
        'store_id',
        'active_from',
        'active_to',
        'status',
        'browsing_mode'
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
	public function getCode() {
		return $this->code;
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
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getActiveFrom() {
		return $this->active_from;
	}

	/**
	 * @return mixed
	 */
	public function getActiveTo() {
		return $this->active_to;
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
	public function getBrowsingMode() {
		return $this->browsing_mode;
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
	public function setCode($value) {
		$this->code = $value;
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
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setActiveFrom($value) {
		$this->active_from = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setActiveTo($value) {
		$this->active_to = $value;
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
	public function setBrowsingMode($value) {
		$this->browsing_mode = $value;
		return $this;
	}



}