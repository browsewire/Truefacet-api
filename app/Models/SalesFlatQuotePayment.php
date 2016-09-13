<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatQuotePayment
 */
class SalesFlatQuotePayment extends Model
{
    protected $table = 'sales_flat_quote_payment';

    protected $primaryKey = 'payment_id';

	public $timestamps = true;

    protected $fillable = [
        'quote_id',
        'method',
        'cc_type',
        'cc_number_enc',
        'cc_last4',
        'cc_cid_enc',
        'cc_owner',
        'cc_exp_month',
        'cc_exp_year',
        'cc_ss_owner',
        'cc_ss_start_month',
        'cc_ss_start_year',
        'cybersource_token',
        'paypal_correlation_id',
        'paypal_payer_id',
        'paypal_payer_status',
        'po_number',
        'ideal_issuer_id',
        'ideal_issuer_list',
        'additional_information',
        'additional_data',
        'cc_ss_issue'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getQuoteId() {
		return $this->quote_id;
	}

	/**
	 * @return mixed
	 */
	public function getMethod() {
		return $this->method;
	}

	/**
	 * @return mixed
	 */
	public function getCcType() {
		return $this->cc_type;
	}

	/**
	 * @return mixed
	 */
	public function getCcNumberEnc() {
		return $this->cc_number_enc;
	}

	/**
	 * @return mixed
	 */
	public function getCcLast4() {
		return $this->cc_last4;
	}

	/**
	 * @return mixed
	 */
	public function getCcCidEnc() {
		return $this->cc_cid_enc;
	}

	/**
	 * @return mixed
	 */
	public function getCcOwner() {
		return $this->cc_owner;
	}

	/**
	 * @return mixed
	 */
	public function getCcExpMonth() {
		return $this->cc_exp_month;
	}

	/**
	 * @return mixed
	 */
	public function getCcExpYear() {
		return $this->cc_exp_year;
	}

	/**
	 * @return mixed
	 */
	public function getCcSsOwner() {
		return $this->cc_ss_owner;
	}

	/**
	 * @return mixed
	 */
	public function getCcSsStartMonth() {
		return $this->cc_ss_start_month;
	}

	/**
	 * @return mixed
	 */
	public function getCcSsStartYear() {
		return $this->cc_ss_start_year;
	}

	/**
	 * @return mixed
	 */
	public function getCybersourceToken() {
		return $this->cybersource_token;
	}

	/**
	 * @return mixed
	 */
	public function getPaypalCorrelationId() {
		return $this->paypal_correlation_id;
	}

	/**
	 * @return mixed
	 */
	public function getPaypalPayerId() {
		return $this->paypal_payer_id;
	}

	/**
	 * @return mixed
	 */
	public function getPaypalPayerStatus() {
		return $this->paypal_payer_status;
	}

	/**
	 * @return mixed
	 */
	public function getPoNumber() {
		return $this->po_number;
	}

	/**
	 * @return mixed
	 */
	public function getIdealIssuerId() {
		return $this->ideal_issuer_id;
	}

	/**
	 * @return mixed
	 */
	public function getIdealIssuerList() {
		return $this->ideal_issuer_list;
	}

	/**
	 * @return mixed
	 */
	public function getAdditionalInformation() {
		return $this->additional_information;
	}

	/**
	 * @return mixed
	 */
	public function getAdditionalData() {
		return $this->additional_data;
	}

	/**
	 * @return mixed
	 */
	public function getCcSsIssue() {
		return $this->cc_ss_issue;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setQuoteId($value) {
		$this->quote_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMethod($value) {
		$this->method = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcType($value) {
		$this->cc_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcNumberEnc($value) {
		$this->cc_number_enc = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcLast4($value) {
		$this->cc_last4 = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcCidEnc($value) {
		$this->cc_cid_enc = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcOwner($value) {
		$this->cc_owner = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcExpMonth($value) {
		$this->cc_exp_month = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcExpYear($value) {
		$this->cc_exp_year = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcSsOwner($value) {
		$this->cc_ss_owner = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcSsStartMonth($value) {
		$this->cc_ss_start_month = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcSsStartYear($value) {
		$this->cc_ss_start_year = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCybersourceToken($value) {
		$this->cybersource_token = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPaypalCorrelationId($value) {
		$this->paypal_correlation_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPaypalPayerId($value) {
		$this->paypal_payer_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPaypalPayerStatus($value) {
		$this->paypal_payer_status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPoNumber($value) {
		$this->po_number = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIdealIssuerId($value) {
		$this->ideal_issuer_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIdealIssuerList($value) {
		$this->ideal_issuer_list = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdditionalInformation($value) {
		$this->additional_information = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdditionalData($value) {
		$this->additional_data = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcSsIssue($value) {
		$this->cc_ss_issue = $value;
		return $this;
	}



}