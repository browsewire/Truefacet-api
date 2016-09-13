<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesBillingAgreement
 */
class SalesBillingAgreement extends Model
{
    protected $table = 'sales_billing_agreement';

    protected $primaryKey = 'agreement_id';

	public $timestamps = true;

    protected $fillable = [
        'customer_id',
        'method_code',
        'reference_id',
        'status',
        'store_id',
        'agreement_label'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCustomerId() {
		return $this->customer_id;
	}

	/**
	 * @return mixed
	 */
	public function getMethodCode() {
		return $this->method_code;
	}

	/**
	 * @return mixed
	 */
	public function getReferenceId() {
		return $this->reference_id;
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
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getAgreementLabel() {
		return $this->agreement_label;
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
	public function setMethodCode($value) {
		$this->method_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReferenceId($value) {
		$this->reference_id = $value;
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
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAgreementLabel($value) {
		$this->agreement_label = $value;
		return $this;
	}



}