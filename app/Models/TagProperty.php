<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TagProperties
 */
class TagProperties extends Model
{
    protected $table = 'tag_properties';

    public $timestamps = false;

    protected $fillable = [
        'tag_id',
        'store_id',
        'base_popularity'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTagId() {
		return $this->tag_id;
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
	public function getBasePopularity() {
		return $this->base_popularity;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTagId($value) {
		$this->tag_id = $value;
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
	public function setBasePopularity($value) {
		$this->base_popularity = $value;
		return $this;
	}



}