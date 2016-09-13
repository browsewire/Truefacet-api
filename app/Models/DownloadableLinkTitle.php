<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DownloadableLinkTitle
 */
class DownloadableLinkTitle extends Model
{
    protected $table = 'downloadable_link_title';

    protected $primaryKey = 'title_id';

	public $timestamps = false;

    protected $fillable = [
        'link_id',
        'store_id',
        'title'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getLinkId() {
		return $this->link_id;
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
	public function getTitle() {
		return $this->title;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkId($value) {
		$this->link_id = $value;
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
	public function setTitle($value) {
		$this->title = $value;
		return $this;
	}



}