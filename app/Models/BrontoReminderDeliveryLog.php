<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoReminderDeliveryLog
 */
class BrontoReminderDeliveryLog extends Model
{
    protected $table = 'bronto_reminder_delivery_log';

    protected $primaryKey = 'log_id';

	public $timestamps = true;

    protected $fillable = [
        'customer_id',
        'customer_email',
        'contact_id',
        'message_id',
        'message_name',
        'delivery_id',
        'sent_at',
        'success',
        'error',
        'fields'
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
	public function getCustomerEmail() {
		return $this->customer_email;
	}

	/**
	 * @return mixed
	 */
	public function getContactId() {
		return $this->contact_id;
	}

	/**
	 * @return mixed
	 */
	public function getMessageId() {
		return $this->message_id;
	}

	/**
	 * @return mixed
	 */
	public function getMessageName() {
		return $this->message_name;
	}

	/**
	 * @return mixed
	 */
	public function getDeliveryId() {
		return $this->delivery_id;
	}

	/**
	 * @return mixed
	 */
	public function getSentAt() {
		return $this->sent_at;
	}

	/**
	 * @return mixed
	 */
	public function getSuccess() {
		return $this->success;
	}

	/**
	 * @return mixed
	 */
	public function getError() {
		return $this->error;
	}

	/**
	 * @return mixed
	 */
	public function getFields() {
		return $this->fields;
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
	public function setCustomerEmail($value) {
		$this->customer_email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setContactId($value) {
		$this->contact_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMessageId($value) {
		$this->message_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMessageName($value) {
		$this->message_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDeliveryId($value) {
		$this->delivery_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSentAt($value) {
		$this->sent_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSuccess($value) {
		$this->success = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setError($value) {
		$this->error = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFields($value) {
		$this->fields = $value;
		return $this;
	}



}