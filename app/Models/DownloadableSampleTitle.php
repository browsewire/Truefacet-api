<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DownloadableSampleTitle
 */
class DownloadableSampleTitle extends Model
{
    protected $table = 'downloadable_sample_title';

    protected $primaryKey = 'title_id';

	public $timestamps = false;

    protected $fillable = [
        'sample_id',
        'store_id',
        'title'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getSampleId() {
		return $this->sample_id;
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
	public function setSampleId($value) {
		$this->sample_id = $value;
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