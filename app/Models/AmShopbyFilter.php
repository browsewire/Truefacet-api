<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AmShopbyFilter
 */
class AmShopbyFilter extends Model
{
    protected $table = 'am_shopby_filter';

    protected $primaryKey = 'filter_id';

	public $timestamps = false;

    protected $fillable = [
        'attribute_id',
        'max_options',
        'sort_by',
        'display_type',
        'hide_counts',
        'is_folded',
        'show_on_list',
        'show_on_view',
        'exclude_from',
        'single_choice',
        'collapsed',
        'seo_noindex',
        'seo_nofollow',
        'seo_rel',
        'depend_on',
        'comment',
        'block_pos',
        'backend_type',
        'slider_type',
        'from_to_widget',
        'value_label',
        'range'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAttributeId() {
		return $this->attribute_id;
	}

	/**
	 * @return mixed
	 */
	public function getMaxOptions() {
		return $this->max_options;
	}

	/**
	 * @return mixed
	 */
	public function getSortBy() {
		return $this->sort_by;
	}

	/**
	 * @return mixed
	 */
	public function getDisplayType() {
		return $this->display_type;
	}

	/**
	 * @return mixed
	 */
	public function getHideCounts() {
		return $this->hide_counts;
	}

	/**
	 * @return mixed
	 */
	public function getIsFolded() {
		return $this->is_folded;
	}

	/**
	 * @return mixed
	 */
	public function getShowOnList() {
		return $this->show_on_list;
	}

	/**
	 * @return mixed
	 */
	public function getShowOnView() {
		return $this->show_on_view;
	}

	/**
	 * @return mixed
	 */
	public function getExcludeFrom() {
		return $this->exclude_from;
	}

	/**
	 * @return mixed
	 */
	public function getSingleChoice() {
		return $this->single_choice;
	}

	/**
	 * @return mixed
	 */
	public function getCollapsed() {
		return $this->collapsed;
	}

	/**
	 * @return mixed
	 */
	public function getSeoNoindex() {
		return $this->seo_noindex;
	}

	/**
	 * @return mixed
	 */
	public function getSeoNofollow() {
		return $this->seo_nofollow;
	}

	/**
	 * @return mixed
	 */
	public function getSeoRel() {
		return $this->seo_rel;
	}

	/**
	 * @return mixed
	 */
	public function getDependOn() {
		return $this->depend_on;
	}

	/**
	 * @return mixed
	 */
	public function getComment() {
		return $this->comment;
	}

	/**
	 * @return mixed
	 */
	public function getBlockPos() {
		return $this->block_pos;
	}

	/**
	 * @return mixed
	 */
	public function getBackendType() {
		return $this->backend_type;
	}

	/**
	 * @return mixed
	 */
	public function getSliderType() {
		return $this->slider_type;
	}

	/**
	 * @return mixed
	 */
	public function getFromToWidget() {
		return $this->from_to_widget;
	}

	/**
	 * @return mixed
	 */
	public function getValueLabel() {
		return $this->value_label;
	}

	/**
	 * @return mixed
	 */
	public function getRange() {
		return $this->range;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setAttributeId($value) {
		$this->attribute_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMaxOptions($value) {
		$this->max_options = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSortBy($value) {
		$this->sort_by = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDisplayType($value) {
		$this->display_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHideCounts($value) {
		$this->hide_counts = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsFolded($value) {
		$this->is_folded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShowOnList($value) {
		$this->show_on_list = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShowOnView($value) {
		$this->show_on_view = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExcludeFrom($value) {
		$this->exclude_from = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSingleChoice($value) {
		$this->single_choice = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCollapsed($value) {
		$this->collapsed = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSeoNoindex($value) {
		$this->seo_noindex = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSeoNofollow($value) {
		$this->seo_nofollow = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSeoRel($value) {
		$this->seo_rel = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDependOn($value) {
		$this->depend_on = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setComment($value) {
		$this->comment = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBlockPos($value) {
		$this->block_pos = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBackendType($value) {
		$this->backend_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSliderType($value) {
		$this->slider_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFromToWidget($value) {
		$this->from_to_widget = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValueLabel($value) {
		$this->value_label = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRange($value) {
		$this->range = $value;
		return $this;
	}



}