<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoReminderRuleLog
 */
class BrontoReminderRuleLog extends Model
{
    protected $table = 'bronto_reminder_rule_log';

    protected $primaryKey = 'log_id';

	public $timestamps = true;

    protected $fillable = [
        'rule_id',
        'unique_id',
        'sent_at',
        'bronto_delivery_id',
        'bronto_message_id'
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
	public function getUniqueId() {
		return $this->unique_id;
	}

	/**
	 * @return mixed
	 */
	public function getSentAt() {
		return $this->sent_at;
	}

	/**
	 * @return mixed
	 */
	public function getBrontoDeliveryId() {
		return $this->bronto_delivery_id;
	}

	/**
	 * @return mixed
	 */
	public function getBrontoMessageId() {
		return $this->bronto_message_id;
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
	public function setUniqueId($value) {
		$this->unique_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSentAt($value) {
		$this->sent_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrontoDeliveryId($value) {
		$this->bronto_delivery_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrontoMessageId($value) {
		$this->bronto_message_id = $value;
		return $this;
	}



}