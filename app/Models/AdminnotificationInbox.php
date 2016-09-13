<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminnotificationInbox
 */
class AdminnotificationInbox extends Model
{
    protected $table = 'adminnotification_inbox';

    protected $primaryKey = 'notification_id';

	public $timestamps = false;

    protected $fillable = [
        'severity',
        'date_added',
        'title',
        'description',
        'url',
        'is_read',
        'is_remove'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getSeverity() {
		return $this->severity;
	}

	/**
	 * @return mixed
	 */
	public function getDateAdded() {
		return $this->date_added;
	}

	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @return mixed
	 */
	public function getDescription() {
		return $this->description;
	}

	/**
	 * @return mixed
	 */
	public function getUrl() {
		return $this->url;
	}

	/**
	 * @return mixed
	 */
	public function getIsRead() {
		return $this->is_read;
	}

	/**
	 * @return mixed
	 */
	public function getIsRemove() {
		return $this->is_remove;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setSeverity($value) {
		$this->severity = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDateAdded($value) {
		$this->date_added = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTitle($value) {
		$this->title = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUrl($value) {
		$this->url = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsRead($value) {
		$this->is_read = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsRemove($value) {
		$this->is_remove = $value;
		return $this;
	}



}