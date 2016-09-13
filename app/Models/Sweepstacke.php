<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Sweepstackes
 */
class Sweepstackes extends Model
{
    protected $table = 'sweepstackes';

    public $timestamps = false;

    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'remember',
        'record',
        'instagram'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getFirstname() {
		return $this->firstname;
	}

	/**
	 * @return mixed
	 */
	public function getLastname() {
		return $this->lastname;
	}

	/**
	 * @return mixed
	 */
	public function getEmail() {
		return $this->email;
	}

	/**
	 * @return mixed
	 */
	public function getRemember() {
		return $this->remember;
	}

	/**
	 * @return mixed
	 */
	public function getRecord() {
		return $this->record;
	}

	/**
	 * @return mixed
	 */
	public function getInstagram() {
		return $this->instagram;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setFirstname($value) {
		$this->firstname = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLastname($value) {
		$this->lastname = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEmail($value) {
		$this->email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRemember($value) {
		$this->remember = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRecord($value) {
		$this->record = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInstagram($value) {
		$this->instagram = $value;
		return $this;
	}



}