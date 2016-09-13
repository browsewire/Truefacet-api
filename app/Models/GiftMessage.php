<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class GiftMessage
 */
class GiftMessage extends Model
{
    protected $table = 'gift_message';

    protected $primaryKey = 'gift_message_id';

	public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'sender',
        'recipient',
        'message'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCustomerId() {
		return $this->customer_id;
	}

	/**
	 * @return mixed
	 */
	public function getSender() {
		return $this->sender;
	}

	/**
	 * @return mixed
	 */
	public function getRecipient() {
		return $this->recipient;
	}

	/**
	 * @return mixed
	 */
	public function getMessage() {
		return $this->message;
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
	public function setSender($value) {
		$this->sender = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRecipient($value) {
		$this->recipient = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMessage($value) {
		$this->message = $value;
		return $this;
	}



}