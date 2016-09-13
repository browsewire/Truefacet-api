<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Sitemap
 */
class Sitemap extends Model
{
    protected $table = 'sitemap';

    protected $primaryKey = 'sitemap_id';

	public $timestamps = false;

    protected $fillable = [
        'sitemap_type',
        'sitemap_filename',
        'sitemap_path',
        'sitemap_time',
        'store_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getSitemapType() {
		return $this->sitemap_type;
	}

	/**
	 * @return mixed
	 */
	public function getSitemapFilename() {
		return $this->sitemap_filename;
	}

	/**
	 * @return mixed
	 */
	public function getSitemapPath() {
		return $this->sitemap_path;
	}

	/**
	 * @return mixed
	 */
	public function getSitemapTime() {
		return $this->sitemap_time;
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
	public function setSitemapType($value) {
		$this->sitemap_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSitemapFilename($value) {
		$this->sitemap_filename = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSitemapPath($value) {
		$this->sitemap_path = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSitemapTime($value) {
		$this->sitemap_time = $value;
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