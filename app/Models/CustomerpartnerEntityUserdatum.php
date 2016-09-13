<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerpartnerEntityUserdata
 */
class CustomerpartnerEntityUserdata extends Model
{
    protected $table = 'customerpartner_entity_userdata';

    protected $primaryKey = 'autoid';

	public $timestamps = false;

    protected $fillable = [
        'firstname',
        'lastname',
        'wantpartner',
        'partnerstatus',
        'email',
        'mageuserid',
        'twitterid',
        'facebookid',
        'bannerpic',
        'logopic',
        'complocality',
        'countrypic',
        'compname',
        'compdesi',
        'compdesihtml',
        'backgroundth'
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
	public function getWantpartner() {
		return $this->wantpartner;
	}

	/**
	 * @return mixed
	 */
	public function getPartnerstatus() {
		return $this->partnerstatus;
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
	public function getMageuserid() {
		return $this->mageuserid;
	}

	/**
	 * @return mixed
	 */
	public function getTwitterid() {
		return $this->twitterid;
	}

	/**
	 * @return mixed
	 */
	public function getFacebookid() {
		return $this->facebookid;
	}

	/**
	 * @return mixed
	 */
	public function getBannerpic() {
		return $this->bannerpic;
	}

	/**
	 * @return mixed
	 */
	public function getLogopic() {
		return $this->logopic;
	}

	/**
	 * @return mixed
	 */
	public function getComplocality() {
		return $this->complocality;
	}

	/**
	 * @return mixed
	 */
	public function getCountrypic() {
		return $this->countrypic;
	}

	/**
	 * @return mixed
	 */
	public function getCompname() {
		return $this->compname;
	}

	/**
	 * @return mixed
	 */
	public function getCompdesi() {
		return $this->compdesi;
	}

	/**
	 * @return mixed
	 */
	public function getCompdesihtml() {
		return $this->compdesihtml;
	}

	/**
	 * @return mixed
	 */
	public function getBackgroundth() {
		return $this->backgroundth;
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
	public function setWantpartner($value) {
		$this->wantpartner = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPartnerstatus($value) {
		$this->partnerstatus = $value;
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
	public function setMageuserid($value) {
		$this->mageuserid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTwitterid($value) {
		$this->twitterid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFacebookid($value) {
		$this->facebookid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBannerpic($value) {
		$this->bannerpic = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLogopic($value) {
		$this->logopic = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setComplocality($value) {
		$this->complocality = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCountrypic($value) {
		$this->countrypic = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCompname($value) {
		$this->compname = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCompdesi($value) {
		$this->compdesi = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCompdesihtml($value) {
		$this->compdesihtml = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBackgroundth($value) {
		$this->backgroundth = $value;
		return $this;
	}



}