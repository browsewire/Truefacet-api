<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class WidgetInstancePageLayout
 */
class WidgetInstancePageLayout extends Model
{
    protected $table = 'widget_instance_page_layout';

    public $timestamps = false;

    protected $fillable = [
        'page_id',
        'layout_update_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getPageId() {
		return $this->page_id;
	}

	/**
	 * @return mixed
	 */
	public function getLayoutUpdateId() {
		return $this->layout_update_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setPageId($value) {
		$this->page_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLayoutUpdateId($value) {
		$this->layout_update_id = $value;
		return $this;
	}



}