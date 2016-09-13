<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoReminderMessage
 */
class BrontoReminderMessage extends Model
{
    protected $table = 'bronto_reminder_message';

    public $timestamps = false;

    protected $fillable = [
        'rule_id',
        'store_id',
        'message_id',
        'send_type',
        'send_flags',
        'label',
        'description'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getRuleId() {
		return $this->rule_id;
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
	public function getMessageId() {
		return $this->message_id;
	}

	/**
	 * @return mixed
	 */
	public function getSendType() {
		return $this->send_type;
	}

	/**
	 * @return mixed
	 */
	public function getSendFlags() {
		return $this->send_flags;
	}

	/**
	 * @return mixed
	 */
	public function getLabel() {
		return $this->label;
	}

	/**
	 * @return mixed
	 */
	public function getDescription() {
		return $this->description;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setRuleId($value) {
		$this->rule_id = $value;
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
	public function setMessageId($value) {
		$this->message_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSendType($value) {
		$this->send_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSendFlags($value) {
		$this->send_flags = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLabel($value) {
		$this->label = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDescription($value) {
		$this->description = $value;
		return $this;
	}



}