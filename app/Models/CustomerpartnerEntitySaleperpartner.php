<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerpartnerEntitySaleperpartner
 */
class CustomerpartnerEntitySaleperpartner extends Model
{
    protected $table = 'customerpartner_entity_saleperpartner';

    protected $primaryKey = 'autoid';

	public $timestamps = false;

    protected $fillable = [
        'mageuserid',
        'totalsale',
        'amountrecived',
        'amountpaid',
        'amountremain',
        'commision'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getMageuserid() {
		return $this->mageuserid;
	}

	/**
	 * @return mixed
	 */
	public function getTotalsale() {
		return $this->totalsale;
	}

	/**
	 * @return mixed
	 */
	public function getAmountrecived() {
		return $this->amountrecived;
	}

	/**
	 * @return mixed
	 */
	public function getAmountpaid() {
		return $this->amountpaid;
	}

	/**
	 * @return mixed
	 */
	public function getAmountremain() {
		return $this->amountremain;
	}

	/**
	 * @return mixed
	 */
	public function getCommision() {
		return $this->commision;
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
	public function setTotalsale($value) {
		$this->totalsale = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAmountrecived($value) {
		$this->amountrecived = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAmountpaid($value) {
		$this->amountpaid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAmountremain($value) {
		$this->amountremain = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCommision($value) {
		$this->commision = $value;
		return $this;
	}



}