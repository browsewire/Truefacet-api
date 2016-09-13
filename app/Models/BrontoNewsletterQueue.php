<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoNewsletterQueue
 */
class BrontoNewsletterQueue extends Model
{
    protected $table = 'bronto_newsletter_queue';

    public $timestamps = true;

    protected $fillable = [
        'queue_id',
        'subscriber_id',
        'store',
        'status',
        'message_preference',
        'source',
        'imported',
        'subscriber_email',
        'bronto_suppressed'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getQueueId() {
		return $this->queue_id;
	}

	/**
	 * @return mixed
	 */
	public function getSubscriberId() {
		return $this->subscriber_id;
	}

	/**
	 * @return mixed
	 */
	public function getStore() {
		return $this->store;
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
	public function getMessagePreference() {
		return $this->message_preference;
	}

	/**
	 * @return mixed
	 */
	public function getSource() {
		return $this->source;
	}

	/**
	 * @return mixed
	 */
	public function getImported() {
		return $this->imported;
	}

	/**
	 * @return mixed
	 */
	public function getSubscriberEmail() {
		return $this->subscriber_email;
	}

	/**
	 * @return mixed
	 */
	public function getBrontoSuppressed() {
		return $this->bronto_suppressed;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setQueueId($value) {
		$this->queue_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubscriberId($value) {
		$this->subscriber_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStore($value) {
		$this->store = $value;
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
	public function setMessagePreference($value) {
		$this->message_preference = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSource($value) {
		$this->source = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setImported($value) {
		$this->imported = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubscriberEmail($value) {
		$this->subscriber_email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrontoSuppressed($value) {
		$this->bronto_suppressed = $value;
		return $this;
	}



}