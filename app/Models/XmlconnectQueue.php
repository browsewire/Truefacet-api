<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class XmlconnectQueue
 */
class XmlconnectQueue extends Model
{
    protected $table = 'xmlconnect_queue';

    protected $primaryKey = 'queue_id';

	public $timestamps = false;

    protected $fillable = [
        'create_time',
        'exec_time',
        'template_id',
        'push_title',
        'message_title',
        'content',
        'status',
        'type'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCreateTime() {
		return $this->create_time;
	}

	/**
	 * @return mixed
	 */
	public function getExecTime() {
		return $this->exec_time;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateId() {
		return $this->template_id;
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
	public function getStatus() {
		return $this->status;
	}

	/**
	 * @return mixed
	 */
	public function getType() {
		return $this->type;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreateTime($value) {
		$this->create_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExecTime($value) {
		$this->exec_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateId($value) {
		$this->template_id = $value;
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
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setType($value) {
		$this->type = $value;
		return $this;
	}



}