<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CmsPageStore
 */
class CmsPageStore extends Model
{
    protected $table = 'cms_page_store';

    public $timestamps = false;

    protected $fillable = [
        'page_id',
        'store_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getPageId() {
		return $this->page_id;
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
	public function setPageId($value) {
		$this->page_id = $value;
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