<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreLayoutUpdate
 */
class CoreLayoutUpdate extends Model
{
    protected $table = 'core_layout_update';

    protected $primaryKey = 'layout_update_id';

	public $timestamps = false;

    protected $fillable = [
        'handle',
        'xml',
        'sort_order'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getHandle() {
		return $this->handle;
	}

	/**
	 * @return mixed
	 */
	public function getXml() {
		return $this->xml;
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
	public function setHandle($value) {
		$this->handle = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setXml($value) {
		$this->xml = $value;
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