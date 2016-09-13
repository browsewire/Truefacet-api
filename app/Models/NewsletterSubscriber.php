<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NewsletterSubscriber
 */
class NewsletterSubscriber extends Model
{
    protected $table = 'newsletter_subscriber';

    protected $primaryKey = 'subscriber_id';

	public $timestamps = true;

    protected $fillable = [
        'store_id',
        'change_status_at',
        'customer_id',
        'subscriber_email',
        'subscriber_status',
        'subscriber_confirm_code',
        'subscriber_source'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getChangeStatusAt() {
		return $this->change_status_at;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerId() {
		return $this->customer_id;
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
	public function getSubscriberStatus() {
		return $this->subscriber_status;
	}

	/**
	 * @return mixed
	 */
	public function getSubscriberConfirmCode() {
		return $this->subscriber_confirm_code;
	}

	/**
	 * @return mixed
	 */
	public function getSubscriberSource() {
		return $this->subscriber_source;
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
	public function setChangeStatusAt($value) {
		$this->change_status_at = $value;
		return $this;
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
	public function setSubscriberEmail($value) {
		$this->subscriber_email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubscriberStatus($value) {
		$this->subscriber_status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubscriberConfirmCode($value) {
		$this->subscriber_confirm_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubscriberSource($value) {
		$this->subscriber_source = $value;
		return $this;
	}



}