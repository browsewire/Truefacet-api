<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class WidgetInstancePage
 */
class WidgetInstancePage extends Model
{
    protected $table = 'widget_instance_page';

    protected $primaryKey = 'page_id';

	public $timestamps = false;

    protected $fillable = [
        'instance_id',
        'page_group',
        'layout_handle',
        'block_reference',
        'page_for',
        'entities',
        'page_template'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getInstanceId() {
		return $this->instance_id;
	}

	/**
	 * @return mixed
	 */
	public function getPageGroup() {
		return $this->page_group;
	}

	/**
	 * @return mixed
	 */
	public function getLayoutHandle() {
		return $this->layout_handle;
	}

	/**
	 * @return mixed
	 */
	public function getBlockReference() {
		return $this->block_reference;
	}

	/**
	 * @return mixed
	 */
	public function getPageFor() {
		return $this->page_for;
	}

	/**
	 * @return mixed
	 */
	public function getEntities() {
		return $this->entities;
	}

	/**
	 * @return mixed
	 */
	public function getPageTemplate() {
		return $this->page_template;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setInstanceId($value) {
		$this->instance_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPageGroup($value) {
		$this->page_group = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLayoutHandle($value) {
		$this->layout_handle = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBlockReference($value) {
		$this->block_reference = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPageFor($value) {
		$this->page_for = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntities($value) {
		$this->entities = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPageTemplate($value) {
		$this->page_template = $value;
		return $this;
	}



}