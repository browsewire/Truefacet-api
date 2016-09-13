<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PollVote
 */
class PollVote extends Model
{
    protected $table = 'poll_vote';

    protected $primaryKey = 'vote_id';

	public $timestamps = false;

    protected $fillable = [
        'poll_id',
        'poll_answer_id',
        'ip_address',
        'customer_id',
        'vote_time'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getPollId() {
		return $this->poll_id;
	}

	/**
	 * @return mixed
	 */
	public function getPollAnswerId() {
		return $this->poll_answer_id;
	}

	/**
	 * @return mixed
	 */
	public function getIpAddress() {
		return $this->ip_address;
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
	public function getVoteTime() {
		return $this->vote_time;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setPollId($value) {
		$this->poll_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPollAnswerId($value) {
		$this->poll_answer_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIpAddress($value) {
		$this->ip_address = $value;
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
	public function setVoteTime($value) {
		$this->vote_time = $value;
		return $this;
	}



}