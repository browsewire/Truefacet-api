<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatOrderPayment
 */
class SalesFlatOrderPayment extends Model
{
    protected $table = 'sales_flat_order_payment';

    protected $primaryKey = 'entity_id';

	public $timestamps = false;

    protected $fillable = [
        'parent_id',
        'base_shipping_captured',
        'shipping_captured',
        'amount_refunded',
        'base_amount_paid',
        'amount_canceled',
        'base_amount_authorized',
        'base_amount_paid_online',
        'base_amount_refunded_online',
        'base_shipping_amount',
        'shipping_amount',
        'amount_paid',
        'amount_authorized',
        'base_amount_ordered',
        'base_shipping_refunded',
        'shipping_refunded',
        'base_amount_refunded',
        'amount_ordered',
        'base_amount_canceled',
        'ideal_transaction_checked',
        'quote_payment_id',
        'additional_data',
        'cc_exp_month',
        'cc_ss_start_year',
        'echeck_bank_name',
        'method',
        'cc_debug_request_body',
        'cc_secure_verify',
        'cybersource_token',
        'ideal_issuer_title',
        'protection_eligibility',
        'cc_approval',
        'cc_last4',
        'cc_status_description',
        'echeck_type',
        'paybox_question_number',
        'cc_debug_response_serialized',
        'cc_ss_start_month',
        'echeck_account_type',
        'last_trans_id',
        'cc_cid_status',
        'cc_owner',
        'cc_type',
        'ideal_issuer_id',
        'po_number',
        'cc_exp_year',
        'cc_status',
        'echeck_routing_number',
        'account_status',
        'anet_trans_method',
        'cc_debug_response_body',
        'cc_ss_issue',
        'echeck_account_name',
        'cc_avs_status',
        'cc_number_enc',
        'cc_trans_id',
        'flo2cash_account_id',
        'paybox_request_number',
        'address_status',
        'additional_information',
        'amount',
        'cc_raw_request',
        'cc_raw_response',
        'customer_payment_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getParentId() {
		return $this->parent_id;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingCaptured() {
		return $this->base_shipping_captured;
	}

	/**
	 * @return mixed
	 */
	public function getShippingCaptured() {
		return $this->shipping_captured;
	}

	/**
	 * @return mixed
	 */
	public function getAmountRefunded() {
		return $this->amount_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getBaseAmountPaid() {
		return $this->base_amount_paid;
	}

	/**
	 * @return mixed
	 */
	public function getAmountCanceled() {
		return $this->amount_canceled;
	}

	/**
	 * @return mixed
	 */
	public function getBaseAmountAuthorized() {
		return $this->base_amount_authorized;
	}

	/**
	 * @return mixed
	 */
	public function getBaseAmountPaidOnline() {
		return $this->base_amount_paid_online;
	}

	/**
	 * @return mixed
	 */
	public function getBaseAmountRefundedOnline() {
		return $this->base_amount_refunded_online;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingAmount() {
		return $this->base_shipping_amount;
	}

	/**
	 * @return mixed
	 */
	public function getShippingAmount() {
		return $this->shipping_amount;
	}

	/**
	 * @return mixed
	 */
	public function getAmountPaid() {
		return $this->amount_paid;
	}

	/**
	 * @return mixed
	 */
	public function getAmountAuthorized() {
		return $this->amount_authorized;
	}

	/**
	 * @return mixed
	 */
	public function getBaseAmountOrdered() {
		return $this->base_amount_ordered;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingRefunded() {
		return $this->base_shipping_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getShippingRefunded() {
		return $this->shipping_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getBaseAmountRefunded() {
		return $this->base_amount_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getAmountOrdered() {
		return $this->amount_ordered;
	}

	/**
	 * @return mixed
	 */
	public function getBaseAmountCanceled() {
		return $this->base_amount_canceled;
	}

	/**
	 * @return mixed
	 */
	public function getIdealTransactionChecked() {
		return $this->ideal_transaction_checked;
	}

	/**
	 * @return mixed
	 */
	public function getQuotePaymentId() {
		return $this->quote_payment_id;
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
	public function getCcExpMonth() {
		return $this->cc_exp_month;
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
	public function getEcheckBankName() {
		return $this->echeck_bank_name;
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
	public function getCcDebugRequestBody() {
		return $this->cc_debug_request_body;
	}

	/**
	 * @return mixed
	 */
	public function getCcSecureVerify() {
		return $this->cc_secure_verify;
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
	public function getIdealIssuerTitle() {
		return $this->ideal_issuer_title;
	}

	/**
	 * @return mixed
	 */
	public function getProtectionEligibility() {
		return $this->protection_eligibility;
	}

	/**
	 * @return mixed
	 */
	public function getCcApproval() {
		return $this->cc_approval;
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
	public function getCcStatusDescription() {
		return $this->cc_status_description;
	}

	/**
	 * @return mixed
	 */
	public function getEcheckType() {
		return $this->echeck_type;
	}

	/**
	 * @return mixed
	 */
	public function getPayboxQuestionNumber() {
		return $this->paybox_question_number;
	}

	/**
	 * @return mixed
	 */
	public function getCcDebugResponseSerialized() {
		return $this->cc_debug_response_serialized;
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
	public function getEcheckAccountType() {
		return $this->echeck_account_type;
	}

	/**
	 * @return mixed
	 */
	public function getLastTransId() {
		return $this->last_trans_id;
	}

	/**
	 * @return mixed
	 */
	public function getCcCidStatus() {
		return $this->cc_cid_status;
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
	public function getCcType() {
		return $this->cc_type;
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
	public function getPoNumber() {
		return $this->po_number;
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
	public function getCcStatus() {
		return $this->cc_status;
	}

	/**
	 * @return mixed
	 */
	public function getEcheckRoutingNumber() {
		return $this->echeck_routing_number;
	}

	/**
	 * @return mixed
	 */
	public function getAccountStatus() {
		return $this->account_status;
	}

	/**
	 * @return mixed
	 */
	public function getAnetTransMethod() {
		return $this->anet_trans_method;
	}

	/**
	 * @return mixed
	 */
	public function getCcDebugResponseBody() {
		return $this->cc_debug_response_body;
	}

	/**
	 * @return mixed
	 */
	public function getCcSsIssue() {
		return $this->cc_ss_issue;
	}

	/**
	 * @return mixed
	 */
	public function getEcheckAccountName() {
		return $this->echeck_account_name;
	}

	/**
	 * @return mixed
	 */
	public function getCcAvsStatus() {
		return $this->cc_avs_status;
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
	public function getCcTransId() {
		return $this->cc_trans_id;
	}

	/**
	 * @return mixed
	 */
	public function getFlo2cashAccountId() {
		return $this->flo2cash_account_id;
	}

	/**
	 * @return mixed
	 */
	public function getPayboxRequestNumber() {
		return $this->paybox_request_number;
	}

	/**
	 * @return mixed
	 */
	public function getAddressStatus() {
		return $this->address_status;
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
	public function getAmount() {
		return $this->amount;
	}

	/**
	 * @return mixed
	 */
	public function getCcRawRequest() {
		return $this->cc_raw_request;
	}

	/**
	 * @return mixed
	 */
	public function getCcRawResponse() {
		return $this->cc_raw_response;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerPaymentId() {
		return $this->customer_payment_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setParentId($value) {
		$this->parent_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingCaptured($value) {
		$this->base_shipping_captured = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingCaptured($value) {
		$this->shipping_captured = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAmountRefunded($value) {
		$this->amount_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseAmountPaid($value) {
		$this->base_amount_paid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAmountCanceled($value) {
		$this->amount_canceled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseAmountAuthorized($value) {
		$this->base_amount_authorized = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseAmountPaidOnline($value) {
		$this->base_amount_paid_online = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseAmountRefundedOnline($value) {
		$this->base_amount_refunded_online = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingAmount($value) {
		$this->base_shipping_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingAmount($value) {
		$this->shipping_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAmountPaid($value) {
		$this->amount_paid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAmountAuthorized($value) {
		$this->amount_authorized = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseAmountOrdered($value) {
		$this->base_amount_ordered = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingRefunded($value) {
		$this->base_shipping_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingRefunded($value) {
		$this->shipping_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseAmountRefunded($value) {
		$this->base_amount_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAmountOrdered($value) {
		$this->amount_ordered = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseAmountCanceled($value) {
		$this->base_amount_canceled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIdealTransactionChecked($value) {
		$this->ideal_transaction_checked = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQuotePaymentId($value) {
		$this->quote_payment_id = $value;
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
	public function setCcExpMonth($value) {
		$this->cc_exp_month = $value;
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
	public function setEcheckBankName($value) {
		$this->echeck_bank_name = $value;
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
	public function setCcDebugRequestBody($value) {
		$this->cc_debug_request_body = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcSecureVerify($value) {
		$this->cc_secure_verify = $value;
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
	public function setIdealIssuerTitle($value) {
		$this->ideal_issuer_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProtectionEligibility($value) {
		$this->protection_eligibility = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcApproval($value) {
		$this->cc_approval = $value;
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
	public function setCcStatusDescription($value) {
		$this->cc_status_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEcheckType($value) {
		$this->echeck_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPayboxQuestionNumber($value) {
		$this->paybox_question_number = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcDebugResponseSerialized($value) {
		$this->cc_debug_response_serialized = $value;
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
	public function setEcheckAccountType($value) {
		$this->echeck_account_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLastTransId($value) {
		$this->last_trans_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcCidStatus($value) {
		$this->cc_cid_status = $value;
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
	public function setCcType($value) {
		$this->cc_type = $value;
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
	public function setPoNumber($value) {
		$this->po_number = $value;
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
	public function setCcStatus($value) {
		$this->cc_status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEcheckRoutingNumber($value) {
		$this->echeck_routing_number = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAccountStatus($value) {
		$this->account_status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAnetTransMethod($value) {
		$this->anet_trans_method = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcDebugResponseBody($value) {
		$this->cc_debug_response_body = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEcheckAccountName($value) {
		$this->echeck_account_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcAvsStatus($value) {
		$this->cc_avs_status = $value;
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
	public function setCcTransId($value) {
		$this->cc_trans_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFlo2cashAccountId($value) {
		$this->flo2cash_account_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPayboxRequestNumber($value) {
		$this->paybox_request_number = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAddressStatus($value) {
		$this->address_status = $value;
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
	public function setAmount($value) {
		$this->amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcRawRequest($value) {
		$this->cc_raw_request = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCcRawResponse($value) {
		$this->cc_raw_response = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerPaymentId($value) {
		$this->customer_payment_id = $value;
		return $this;
	}



}