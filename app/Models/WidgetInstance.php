<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class WidgetInstance
 */
class WidgetInstance extends Model
{
    protected $table = 'widget_instance';

    protected $primaryKey = 'instance_id';

	public $timestamps = false;

    protected $fillable = [
        'instance_type',
        'package_theme',
        'title',
        'store_ids',
        'widget_parameters',
        'sort_order'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getInstanceType() {
		return $this->instance_type;
	}

	/**
	 * @return mixed
	 */
	public function getPackageTheme() {
		return $this->package_theme;
	}

	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @return mixed
	 */
	public function getStoreIds() {
		return $this->store_ids;
	}

	/**
	 * @return mixed
	 */
	public function getWidgetParameters() {
		return $this->widget_parameters;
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
	public function setInstanceType($value) {
		$this->instance_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPackageTheme($value) {
		$this->package_theme = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreIds($value) {
		$this->store_ids = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWidgetParameters($value) {
		$this->widget_parameters = $value;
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