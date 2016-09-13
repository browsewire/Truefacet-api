<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ImportexportImportdata
 */
class ImportexportImportdata extends Model
{
    protected $table = 'importexport_importdata';

    public $timestamps = false;

    protected $fillable = [
        'entity',
        'behavior',
        'data'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEntity() {
		return $this->entity;
	}

	/**
	 * @return mixed
	 */
	public function getBehavior() {
		return $this->behavior;
	}

	/**
	 * @return mixed
	 */
	public function getData() {
		return $this->data;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntity($value) {
		$this->entity = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBehavior($value) {
		$this->behavior = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setData($value) {
		$this->data = $value;
		return $this;
	}



}