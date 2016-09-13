<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CheckoutAgreementStore
 */
class CheckoutAgreementStore extends Model
{
    protected $table = 'checkout_agreement_store';

    public $timestamps = false;

    protected $fillable = [
        'agreement_id',
        'store_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAgreementId() {
		return $this->agreement_id;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setAgreementId($value) {
		$this->agreement_id = $value;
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



}