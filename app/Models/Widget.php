<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Widget
 */
class Widget extends Model
{
    protected $table = 'widget';

    protected $primaryKey = 'widget_id';

	public $timestamps = false;

    protected $fillable = [
        'widget_code',
        'widget_type',
        'parameters'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getWidgetCode() {
		return $this->widget_code;
	}

	/**
	 * @return mixed
	 */
	public function getWidgetType() {
		return $this->widget_type;
	}

	/**
	 * @return mixed
	 */
	public function getParameters() {
		return $this->parameters;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setWidgetCode($value) {
		$this->widget_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWidgetType($value) {
		$this->widget_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setParameters($value) {
		$this->parameters = $value;
		return $this;
	}



}