<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DownloadableSample
 */
class DownloadableSample extends Model
{
    protected $table = 'downloadable_sample';

    protected $primaryKey = 'sample_id';

	public $timestamps = false;

    protected $fillable = [
        'product_id',
        'sample_url',
        'sample_file',
        'sample_type',
        'sort_order'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getSampleUrl() {
		return $this->sample_url;
	}

	/**
	 * @return mixed
	 */
	public function getSampleFile() {
		return $this->sample_file;
	}

	/**
	 * @return mixed
	 */
	public function getSampleType() {
		return $this->sample_type;
	}

	/**
	 * @return mixed
	 */
	public function getSortOrder() {
		return $this->sort_order;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductId($value) {
		$this->product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSampleUrl($value) {
		$this->sample_url = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSampleFile($value) {
		$this->sample_file = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSampleType($value) {
		$this->sample_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSortOrder($value) {
		$this->sort_order = $value;
		return $this;
	}



}