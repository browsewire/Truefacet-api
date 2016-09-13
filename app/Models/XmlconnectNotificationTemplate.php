<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class XmlconnectNotificationTemplate
 */
class XmlconnectNotificationTemplate extends Model
{
    protected $table = 'xmlconnect_notification_template';

    protected $primaryKey = 'template_id';

	public $timestamps = true;

    protected $fillable = [
        'name',
        'push_title',
        'message_title',
        'content',
        'modified_at',
        'application_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getName() {
		return $this->name;
	}

	/**
	 * @return mixed
	 */
	public function getPushTitle() {
		return $this->push_title;
	}

	/**
	 * @return mixed
	 */
	public function getMessageTitle() {
		return $this->message_title;
	}

	/**
	 * @return mixed
	 */
	public function getContent() {
		return $this->content;
	}

	/**
	 * @return mixed
	 */
	public function getModifiedAt() {
		return $this->modified_at;
	}

	/**
	 * @return mixed
	 */
	public function getApplicationId() {
		return $this->application_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setName($value) {
		$this->name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPushTitle($value) {
		$this->push_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMessageTitle($value) {
		$this->message_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setContent($value) {
		$this->content = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setModifiedAt($value) {
		$this->modified_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setApplicationId($value) {
		$this->application_id = $value;
		return $this;
	}



}