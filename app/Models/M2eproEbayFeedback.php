<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayFeedback
 */
class M2eproEbayFeedback extends Model
{
    protected $table = 'm2epro_ebay_feedback';

    public $timestamps = false;

    protected $fillable = [
        'account_id',
        'ebay_item_id',
        'ebay_item_title',
        'ebay_transaction_id',
        'buyer_name',
        'buyer_feedback_id',
        'buyer_feedback_text',
        'buyer_feedback_date',
        'buyer_feedback_type',
        'seller_feedback_id',
        'seller_feedback_text',
        'seller_feedback_date',
        'seller_feedback_type',
        'last_response_attempt_date',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAccountId() {
		return $this->account_id;
	}

	/**
	 * @return mixed
	 */
	public function getEbayItemId() {
		return $this->ebay_item_id;
	}

	/**
	 * @return mixed
	 */
	public function getEbayItemTitle() {
		return $this->ebay_item_title;
	}

	/**
	 * @return mixed
	 */
	public function getEbayTransactionId() {
		return $this->ebay_transaction_id;
	}

	/**
	 * @return mixed
	 */
	public function getBuyerName() {
		return $this->buyer_name;
	}

	/**
	 * @return mixed
	 */
	public function getBuyerFeedbackId() {
		return $this->buyer_feedback_id;
	}

	/**
	 * @return mixed
	 */
	public function getBuyerFeedbackText() {
		return $this->buyer_feedback_text;
	}

	/**
	 * @return mixed
	 */
	public function getBuyerFeedbackDate() {
		return $this->buyer_feedback_date;
	}

	/**
	 * @return mixed
	 */
	public function getBuyerFeedbackType() {
		return $this->buyer_feedback_type;
	}

	/**
	 * @return mixed
	 */
	public function getSellerFeedbackId() {
		return $this->seller_feedback_id;
	}

	/**
	 * @return mixed
	 */
	public function getSellerFeedbackText() {
		return $this->seller_feedback_text;
	}

	/**
	 * @return mixed
	 */
	public function getSellerFeedbackDate() {
		return $this->seller_feedback_date;
	}

	/**
	 * @return mixed
	 */
	public function getSellerFeedbackType() {
		return $this->seller_feedback_type;
	}

	/**
	 * @return mixed
	 */
	public function getLastResponseAttemptDate() {
		return $this->last_response_attempt_date;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateDate() {
		return $this->update_date;
	}

	/**
	 * @return mixed
	 */
	public function getCreateDate() {
		return $this->create_date;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setAccountId($value) {
		$this->account_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEbayItemId($value) {
		$this->ebay_item_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEbayItemTitle($value) {
		$this->ebay_item_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEbayTransactionId($value) {
		$this->ebay_transaction_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBuyerName($value) {
		$this->buyer_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBuyerFeedbackId($value) {
		$this->buyer_feedback_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBuyerFeedbackText($value) {
		$this->buyer_feedback_text = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBuyerFeedbackDate($value) {
		$this->buyer_feedback_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBuyerFeedbackType($value) {
		$this->buyer_feedback_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSellerFeedbackId($value) {
		$this->seller_feedback_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSellerFeedbackText($value) {
		$this->seller_feedback_text = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSellerFeedbackDate($value) {
		$this->seller_feedback_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSellerFeedbackType($value) {
		$this->seller_feedback_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLastResponseAttemptDate($value) {
		$this->last_response_attempt_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateDate($value) {
		$this->update_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreateDate($value) {
		$this->create_date = $value;
		return $this;
	}



}