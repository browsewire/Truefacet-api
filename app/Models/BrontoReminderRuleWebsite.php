<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoReminderRuleWebsite
 */
class BrontoReminderRuleWebsite extends Model
{
    protected $table = 'bronto_reminder_rule_website';

    public $timestamps = false;

    protected $fillable = [
        'rule_id',
        'website_id'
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
	public function getWebsiteId() {
		return $this->website_id;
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
	public function setWebsiteId($value) {
		$this->website_id = $value;
		return $this;
	}



}