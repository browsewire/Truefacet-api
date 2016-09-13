<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreCacheTag
 */
class CoreCacheTag extends Model
{
    protected $table = 'core_cache_tag';

    public $timestamps = false;

    protected $fillable = [
        'tag',
        'cache_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTag() {
		return $this->tag;
	}

	/**
	 * @return mixed
	 */
	public function getCacheId() {
		return $this->cache_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTag($value) {
		$this->tag = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCacheId($value) {
		$this->cache_id = $value;
		return $this;
	}



}