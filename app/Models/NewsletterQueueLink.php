<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NewsletterQueueLink
 */
class NewsletterQueueLink extends Model
{
    protected $table = 'newsletter_queue_link';

    protected $primaryKey = 'queue_link_id';

	public $timestamps = true;

    protected $fillable = [
        'queue_id',
        'subscriber_id',
        'letter_sent_at'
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
	public function getLetterSentAt() {
		return $this->letter_sent_at;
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
	public function setLetterSentAt($value) {
		$this->letter_sent_at = $value;
		return $this;
	}



}