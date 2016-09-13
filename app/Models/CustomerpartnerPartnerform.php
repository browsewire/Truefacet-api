<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerpartnerPartnerform
 */
class CustomerpartnerPartnerform extends Model
{
    protected $table = 'customerpartner_partnerform';

    public $timestamps = true;

    protected $fillable = [
        'name',
        'company',
        'email',
        'Phone',
        'msg'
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
	public function getCompany() {
		return $this->company;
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
	public function getPhone() {
		return $this->Phone;
	}

	/**
	 * @return mixed
	 */
	public function getMsg() {
		return $this->msg;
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
	public function setCompany($value) {
		$this->company = $value;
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
	public function setPhone($value) {
		$this->Phone = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMsg($value) {
		$this->msg = $value;
		return $this;
	}



}