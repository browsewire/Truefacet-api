<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RanviFeedEntity
 */
class RanviFeedEntity extends Model
{
    protected $table = 'ranvi_feed_entity';

    public $timestamps = true;

    protected $fillable = [
        'name',
        'store_id',
        'type',
        'status',
        'filename',
        'content',
        'filter',
        'generated_at',
        'cron_started_at',
        'show_headers',
        'enclosure',
        'delimiter',
        'remove_lb',
        'iteration_limit',
        'upload_day',
        'upload_hour',
        'upload_hour_to',
        'upload_interval',
        'use_layer',
        'use_disabled',
        'restart_cron'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getName() {
		return $this->name;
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
	public function getType() {
		return $this->type;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
	}

	/**
	 * @return mixed
	 */
	public function getFilename() {
		return $this->filename;
	}

	/**
	 * @return mixed
	 */
	public function getContent() {
		return $this->content;
	}

	/**
	 * @return mixed
	 */
	public function getFilter() {
		return $this->filter;
	}

	/**
	 * @return mixed
	 */
	public function getGeneratedAt() {
		return $this->generated_at;
	}

	/**
	 * @return mixed
	 */
	public function getCronStartedAt() {
		return $this->cron_started_at;
	}

	/**
	 * @return mixed
	 */
	public function getShowHeaders() {
		return $this->show_headers;
	}

	/**
	 * @return mixed
	 */
	public function getEnclosure() {
		return $this->enclosure;
	}

	/**
	 * @return mixed
	 */
	public function getDelimiter() {
		return $this->delimiter;
	}

	/**
	 * @return mixed
	 */
	public function getRemoveLb() {
		return $this->remove_lb;
	}

	/**
	 * @return mixed
	 */
	public function getIterationLimit() {
		return $this->iteration_limit;
	}

	/**
	 * @return mixed
	 */
	public function getUploadDay() {
		return $this->upload_day;
	}

	/**
	 * @return mixed
	 */
	public function getUploadHour() {
		return $this->upload_hour;
	}

	/**
	 * @return mixed
	 */
	public function getUploadHourTo() {
		return $this->upload_hour_to;
	}

	/**
	 * @return mixed
	 */
	public function getUploadInterval() {
		return $this->upload_interval;
	}

	/**
	 * @return mixed
	 */
	public function getUseLayer() {
		return $this->use_layer;
	}

	/**
	 * @return mixed
	 */
	public function getUseDisabled() {
		return $this->use_disabled;
	}

	/**
	 * @return mixed
	 */
	public function getRestartCron() {
		return $this->restart_cron;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setName($value) {
		$this->name = $value;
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
	public function setType($value) {
		$this->type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFilename($value) {
		$this->filename = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setContent($value) {
		$this->content = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFilter($value) {
		$this->filter = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGeneratedAt($value) {
		$this->generated_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCronStartedAt($value) {
		$this->cron_started_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShowHeaders($value) {
		$this->show_headers = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEnclosure($value) {
		$this->enclosure = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDelimiter($value) {
		$this->delimiter = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRemoveLb($value) {
		$this->remove_lb = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIterationLimit($value) {
		$this->iteration_limit = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUploadDay($value) {
		$this->upload_day = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUploadHour($value) {
		$this->upload_hour = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUploadHourTo($value) {
		$this->upload_hour_to = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUploadInterval($value) {
		$this->upload_interval = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUseLayer($value) {
		$this->use_layer = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUseDisabled($value) {
		$this->use_disabled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRestartCron($value) {
		$this->restart_cron = $value;
		return $this;
	}



}