<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SmtpproEmailLog
 */
class SmtpproEmailLog extends Model
{
    protected $table = 'smtppro_email_log';

    protected $primaryKey = 'email_id';

	public $timestamps = true;

    protected $fillable = [
        'log_at',
        'to',
        'template',
        'subject',
        'email_body'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getLogAt() {
		return $this->log_at;
	}

	/**
	 * @return mixed
	 */
	public function getTo() {
		return $this->to;
	}

	/**
	 * @return mixed
	 */
	public function getTemplate() {
		return $this->template;
	}

	/**
	 * @return mixed
	 */
	public function getSubject() {
		return $this->subject;
	}

	/**
	 * @return mixed
	 */
	public function getEmailBody() {
		return $this->email_body;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setLogAt($value) {
		$this->log_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTo($value) {
		$this->to = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplate($value) {
		$this->template = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubject($value) {
		$this->subject = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEmailBody($value) {
		$this->email_body = $value;
		return $this;
	}



}