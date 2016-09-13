<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DownloadableLink
 */
class DownloadableLink extends Model
{
    protected $table = 'downloadable_link';

    protected $primaryKey = 'link_id';

	public $timestamps = false;

    protected $fillable = [
        'product_id',
        'sort_order',
        'number_of_downloads',
        'is_shareable',
        'link_url',
        'link_file',
        'link_type',
        'sample_url',
        'sample_file',
        'sample_type'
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
	public function getSortOrder() {
		return $this->sort_order;
	}

	/**
	 * @return mixed
	 */
	public function getNumberOfDownloads() {
		return $this->number_of_downloads;
	}

	/**
	 * @return mixed
	 */
	public function getIsShareable() {
		return $this->is_shareable;
	}

	/**
	 * @return mixed
	 */
	public function getLinkUrl() {
		return $this->link_url;
	}

	/**
	 * @return mixed
	 */
	public function getLinkFile() {
		return $this->link_file;
	}

	/**
	 * @return mixed
	 */
	public function getLinkType() {
		return $this->link_type;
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
	public function setSortOrder($value) {
		$this->sort_order = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNumberOfDownloads($value) {
		$this->number_of_downloads = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsShareable($value) {
		$this->is_shareable = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkUrl($value) {
		$this->link_url = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkFile($value) {
		$this->link_file = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkType($value) {
		$this->link_type = $value;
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



}