<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PollAnswer
 */
class PollAnswer extends Model
{
    protected $table = 'poll_answer';

    protected $primaryKey = 'answer_id';

	public $timestamps = false;

    protected $fillable = [
        'poll_id',
        'answer_title',
        'votes_count',
        'answer_order'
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
	public function getAnswerTitle() {
		return $this->answer_title;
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
	public function getAnswerOrder() {
		return $this->answer_order;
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
	public function setAnswerTitle($value) {
		$this->answer_title = $value;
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
	public function setAnswerOrder($value) {
		$this->answer_order = $value;
		return $this;
	}



}