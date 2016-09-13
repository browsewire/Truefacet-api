<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PaypalSettlementReportRow
 */
class PaypalSettlementReportRow extends Model
{
    protected $table = 'paypal_settlement_report_row';

    protected $primaryKey = 'row_id';

	public $timestamps = false;

    protected $fillable = [
        'report_id',
        'transaction_id',
        'invoice_id',
        'paypal_reference_id',
        'paypal_reference_id_type',
        'transaction_event_code',
        'transaction_initiation_date',
        'transaction_completion_date',
        'transaction_debit_or_credit',
        'gross_transaction_amount',
        'gross_transaction_currency',
        'fee_debit_or_credit',
        'fee_amount',
        'fee_currency',
        'custom_field',
        'consumer_id',
        'payment_tracking_id',
        'store_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getReportId() {
		return $this->report_id;
	}

	/**
	 * @return mixed
	 */
	public function getTransactionId() {
		return $this->transaction_id;
	}

	/**
	 * @return mixed
	 */
	public function getInvoiceId() {
		return $this->invoice_id;
	}

	/**
	 * @return mixed
	 */
	public function getPaypalReferenceId() {
		return $this->paypal_reference_id;
	}

	/**
	 * @return mixed
	 */
	public function getPaypalReferenceIdType() {
		return $this->paypal_reference_id_type;
	}

	/**
	 * @return mixed
	 */
	public function getTransactionEventCode() {
		return $this->transaction_event_code;
	}

	/**
	 * @return mixed
	 */
	public function getTransactionInitiationDate() {
		return $this->transaction_initiation_date;
	}

	/**
	 * @return mixed
	 */
	public function getTransactionCompletionDate() {
		return $this->transaction_completion_date;
	}

	/**
	 * @return mixed
	 */
	public function getTransactionDebitOrCredit() {
		return $this->transaction_debit_or_credit;
	}

	/**
	 * @return mixed
	 */
	public function getGrossTransactionAmount() {
		return $this->gross_transaction_amount;
	}

	/**
	 * @return mixed
	 */
	public function getGrossTransactionCurrency() {
		return $this->gross_transaction_currency;
	}

	/**
	 * @return mixed
	 */
	public function getFeeDebitOrCredit() {
		return $this->fee_debit_or_credit;
	}

	/**
	 * @return mixed
	 */
	public function getFeeAmount() {
		return $this->fee_amount;
	}

	/**
	 * @return mixed
	 */
	public function getFeeCurrency() {
		return $this->fee_currency;
	}

	/**
	 * @return mixed
	 */
	public function getCustomField() {
		return $this->custom_field;
	}

	/**
	 * @return mixed
	 */
	public function getConsumerId() {
		return $this->consumer_id;
	}

	/**
	 * @return mixed
	 */
	public function getPaymentTrackingId() {
		return $this->payment_tracking_id;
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
	public function setReportId($value) {
		$this->report_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTransactionId($value) {
		$this->transaction_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInvoiceId($value) {
		$this->invoice_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPaypalReferenceId($value) {
		$this->paypal_reference_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPaypalReferenceIdType($value) {
		$this->paypal_reference_id_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTransactionEventCode($value) {
		$this->transaction_event_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTransactionInitiationDate($value) {
		$this->transaction_initiation_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTransactionCompletionDate($value) {
		$this->transaction_completion_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTransactionDebitOrCredit($value) {
		$this->transaction_debit_or_credit = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGrossTransactionAmount($value) {
		$this->gross_transaction_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGrossTransactionCurrency($value) {
		$this->gross_transaction_currency = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFeeDebitOrCredit($value) {
		$this->fee_debit_or_credit = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFeeAmount($value) {
		$this->fee_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFeeCurrency($value) {
		$this->fee_currency = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomField($value) {
		$this->custom_field = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConsumerId($value) {
		$this->consumer_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPaymentTrackingId($value) {
		$this->payment_tracking_id = $value;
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