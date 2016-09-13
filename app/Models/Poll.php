<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Poll
 */
class Poll extends Model
{
    protected $table = 'poll';

    protected $primaryKey = 'poll_id';

	public $timestamps = false;

    protected $fillable = [
        'poll_title',
        'votes_count',
        'store_id',
        'date_posted',
        'date_closed',
        'active',
        'closed',
        'answers_display'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getPollTitle() {
		return $this->poll_title;
	}

	/**
	 * @return mixed
	 */
	public function getVotesCount() {
		return $this->votes_count;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getDatePosted() {
		return $this->date_posted;
	}

	/**
	 * @return mixed
	 */
	public function getDateClosed() {
		return $this->date_closed;
	}

	/**
	 * @return mixed
	 */
	public function getActive() {
		return $this->active;
	}

	/**
	 * @return mixed
	 */
	public function getClosed() {
		return $this->closed;
	}

	/**
	 * @return mixed
	 */
	public function getAnswersDisplay() {
		return $this->answers_display;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setPollTitle($value) {
		$this->poll_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVotesCount($value) {
		$this->votes_count = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDatePosted($value) {
		$this->date_posted = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDateClosed($value) {
		$this->date_closed = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setActive($value) {
		$this->active = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setClosed($value) {
		$this->closed = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAnswersDisplay($value) {
		$this->answers_display = $value;
		return $this;
	}



}