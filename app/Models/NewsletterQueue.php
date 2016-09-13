<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NewsletterQueue
 */
class NewsletterQueue extends Model
{
    protected $table = 'newsletter_queue';

    protected $primaryKey = 'queue_id';

	public $timestamps = true;

    protected $fillable = [
        'template_id',
        'newsletter_type',
        'newsletter_text',
        'newsletter_styles',
        'newsletter_subject',
        'newsletter_sender_name',
        'newsletter_sender_email',
        'queue_status',
        'queue_start_at',
        'queue_finish_at'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTemplateId() {
		return $this->template_id;
	}

	/**
	 * @return mixed
	 */
	public function getNewsletterType() {
		return $this->newsletter_type;
	}

	/**
	 * @return mixed
	 */
	public function getNewsletterText() {
		return $this->newsletter_text;
	}

	/**
	 * @return mixed
	 */
	public function getNewsletterStyles() {
		return $this->newsletter_styles;
	}

	/**
	 * @return mixed
	 */
	public function getNewsletterSubject() {
		return $this->newsletter_subject;
	}

	/**
	 * @return mixed
	 */
	public function getNewsletterSenderName() {
		return $this->newsletter_sender_name;
	}

	/**
	 * @return mixed
	 */
	public function getNewsletterSenderEmail() {
		return $this->newsletter_sender_email;
	}

	/**
	 * @return mixed
	 */
	public function getQueueStatus() {
		return $this->queue_status;
	}

	/**
	 * @return mixed
	 */
	public function getQueueStartAt() {
		return $this->queue_start_at;
	}

	/**
	 * @return mixed
	 */
	public function getQueueFinishAt() {
		return $this->queue_finish_at;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateId($value) {
		$this->template_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNewsletterType($value) {
		$this->newsletter_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNewsletterText($value) {
		$this->newsletter_text = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNewsletterStyles($value) {
		$this->newsletter_styles = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNewsletterSubject($value) {
		$this->newsletter_subject = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNewsletterSenderName($value) {
		$this->newsletter_sender_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNewsletterSenderEmail($value) {
		$this->newsletter_sender_email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQueueStatus($value) {
		$this->queue_status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQueueStartAt($value) {
		$this->queue_start_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQueueFinishAt($value) {
		$this->queue_finish_at = $value;
		return $this;
	}



}