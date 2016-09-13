<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerpartnerEntitySaleslist
 */
class CustomerpartnerEntitySaleslist extends Model
{
    protected $table = 'customerpartner_entity_saleslist';

    protected $primaryKey = 'autoid';

	public $timestamps = true;

    protected $fillable = [
        'mageproid',
        'mageorderid',
        'magerealorderid',
        'magequantity',
        'mageproownerid',
        'cpprostatus',
        'magebuyerid',
        'mageproprice',
        'mageproname',
        'totalamount',
        'totalcommision',
        'actualparterprocost',
        'cleared_at',
        'notifycomment',
        'sellerpayout',
        'sellerpayouttype'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getMageproid() {
		return $this->mageproid;
	}

	/**
	 * @return mixed
	 */
	public function getMageorderid() {
		return $this->mageorderid;
	}

	/**
	 * @return mixed
	 */
	public function getMagerealorderid() {
		return $this->magerealorderid;
	}

	/**
	 * @return mixed
	 */
	public function getMagequantity() {
		return $this->magequantity;
	}

	/**
	 * @return mixed
	 */
	public function getMageproownerid() {
		return $this->mageproownerid;
	}

	/**
	 * @return mixed
	 */
	public function getCpprostatus() {
		return $this->cpprostatus;
	}

	/**
	 * @return mixed
	 */
	public function getMagebuyerid() {
		return $this->magebuyerid;
	}

	/**
	 * @return mixed
	 */
	public function getMageproprice() {
		return $this->mageproprice;
	}

	/**
	 * @return mixed
	 */
	public function getMageproname() {
		return $this->mageproname;
	}

	/**
	 * @return mixed
	 */
	public function getTotalamount() {
		return $this->totalamount;
	}

	/**
	 * @return mixed
	 */
	public function getTotalcommision() {
		return $this->totalcommision;
	}

	/**
	 * @return mixed
	 */
	public function getActualparterprocost() {
		return $this->actualparterprocost;
	}

	/**
	 * @return mixed
	 */
	public function getClearedAt() {
		return $this->cleared_at;
	}

	/**
	 * @return mixed
	 */
	public function getNotifycomment() {
		return $this->notifycomment;
	}

	/**
	 * @return mixed
	 */
	public function getSellerpayout() {
		return $this->sellerpayout;
	}

	/**
	 * @return mixed
	 */
	public function getSellerpayouttype() {
		return $this->sellerpayouttype;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setMageproid($value) {
		$this->mageproid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMageorderid($value) {
		$this->mageorderid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMagerealorderid($value) {
		$this->magerealorderid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMagequantity($value) {
		$this->magequantity = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMageproownerid($value) {
		$this->mageproownerid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCpprostatus($value) {
		$this->cpprostatus = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMagebuyerid($value) {
		$this->magebuyerid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMageproprice($value) {
		$this->mageproprice = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMageproname($value) {
		$this->mageproname = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalamount($value) {
		$this->totalamount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalcommision($value) {
		$this->totalcommision = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setActualparterprocost($value) {
		$this->actualparterprocost = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setClearedAt($value) {
		$this->cleared_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNotifycomment($value) {
		$this->notifycomment = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSellerpayout($value) {
		$this->sellerpayout = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSellerpayouttype($value) {
		$this->sellerpayouttype = $value;
		return $this;
	}



}