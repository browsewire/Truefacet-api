<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CmsPage
 */
class CmsPage extends Model
{
    protected $table = 'cms_page';

    protected $primaryKey = 'page_id';

	public $timestamps = false;

    protected $fillable = [
        'title',
        'root_template',
        'meta_keywords',
        'meta_description',
        'identifier',
        'content_heading',
        'content',
        'creation_time',
        'update_time',
        'is_active',
        'sort_order',
        'layout_update_xml',
        'custom_theme',
        'custom_root_template',
        'custom_layout_update_xml',
        'custom_theme_from',
        'custom_theme_to'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @return mixed
	 */
	public function getRootTemplate() {
		return $this->root_template;
	}

	/**
	 * @return mixed
	 */
	public function getMetaKeywords() {
		return $this->meta_keywords;
	}

	/**
	 * @return mixed
	 */
	public function getMetaDescription() {
		return $this->meta_description;
	}

	/**
	 * @return mixed
	 */
	public function getIdentifier() {
		return $this->identifier;
	}

	/**
	 * @return mixed
	 */
	public function getContentHeading() {
		return $this->content_heading;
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
	public function getCreationTime() {
		return $this->creation_time;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateTime() {
		return $this->update_time;
	}

	/**
	 * @return mixed
	 */
	public function getIsActive() {
		return $this->is_active;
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
	public function getLayoutUpdateXml() {
		return $this->layout_update_xml;
	}

	/**
	 * @return mixed
	 */
	public function getCustomTheme() {
		return $this->custom_theme;
	}

	/**
	 * @return mixed
	 */
	public function getCustomRootTemplate() {
		return $this->custom_root_template;
	}

	/**
	 * @return mixed
	 */
	public function getCustomLayoutUpdateXml() {
		return $this->custom_layout_update_xml;
	}

	/**
	 * @return mixed
	 */
	public function getCustomThemeFrom() {
		return $this->custom_theme_from;
	}

	/**
	 * @return mixed
	 */
	public function getCustomThemeTo() {
		return $this->custom_theme_to;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTitle($value) {
		$this->title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRootTemplate($value) {
		$this->root_template = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMetaKeywords($value) {
		$this->meta_keywords = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMetaDescription($value) {
		$this->meta_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIdentifier($value) {
		$this->identifier = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setContentHeading($value) {
		$this->content_heading = $value;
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
	public function setCreationTime($value) {
		$this->creation_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateTime($value) {
		$this->update_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsActive($value) {
		$this->is_active = $value;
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
	public function setLayoutUpdateXml($value) {
		$this->layout_update_xml = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomTheme($value) {
		$this->custom_theme = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomRootTemplate($value) {
		$this->custom_root_template = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomLayoutUpdateXml($value) {
		$this->custom_layout_update_xml = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomThemeFrom($value) {
		$this->custom_theme_from = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomThemeTo($value) {
		$this->custom_theme_to = $value;
		return $this;
	}



}