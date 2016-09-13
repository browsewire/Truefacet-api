<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoNewsItem
 */
class BrontoNewsItem extends Model
{
    protected $table = 'bronto_news_item';

    protected $primaryKey = 'item_id';

	public $timestamps = false;

    protected $fillable = [
        'link',
        'title',
        'description',
        'pub_date',
        'type',
        'notification_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getLink() {
		return $this->link;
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
	public function getPubDate() {
		return $this->pub_date;
	}

	/**
	 * @return mixed
	 */
	public function getType() {
		return $this->type;
	}

	/**
	 * @return mixed
	 */
	public function getNotificationId() {
		return $this->notification_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setLink($value) {
		$this->link = $value;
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
	public function setPubDate($value) {
		$this->pub_date = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNotificationId($value) {
		$this->notification_id = $value;
		return $this;
	}



}