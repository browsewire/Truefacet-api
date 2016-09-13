<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NewsletterProblem
 */
class NewsletterProblem extends Model
{
    protected $table = 'newsletter_problem';

    protected $primaryKey = 'problem_id';

	public $timestamps = false;

    protected $fillable = [
        'subscriber_id',
        'queue_id',
        'problem_error_code',
        'problem_error_text'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getSubscriberId() {
		return $this->subscriber_id;
	}

	/**
	 * @return mixed
	 */
	public function getQueueId() {
		return $this->queue_id;
	}

	/**
	 * @return mixed
	 */
	public function getProblemErrorCode() {
		return $this->problem_error_code;
	}

	/**
	 * @return mixed
	 */
	public function getProblemErrorText() {
		return $this->problem_error_text;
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
	public function setQueueId($value) {
		$this->queue_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProblemErrorCode($value) {
		$this->problem_error_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProblemErrorText($value) {
		$this->problem_error_text = $value;
		return $this;
	}



}