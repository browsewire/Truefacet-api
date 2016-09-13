<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PollStore
 */
class PollStore extends Model
{
    protected $table = 'poll_store';

    public $timestamps = false;

    protected $fillable = [
        'poll_id',
        'store_id'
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
	public function getStoreId() {
		return $this->store_id;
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
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}



}