<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreWebsite
 */
class CoreWebsite extends Model
{
    protected $table = 'core_website';

    protected $primaryKey = 'website_id';

	public $timestamps = false;

    protected $fillable = [
        'code',
        'name',
        'sort_order',
        'default_group_id',
        'is_default'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCode() {
		return $this->code;
	}

	/**
	 * @return mixed
	 */
	public function getName() {
		return $this->name;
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
	public function getDefaultGroupId() {
		return $this->default_group_id;
	}

	/**
	 * @return mixed
	 */
	public function getIsDefault() {
		return $this->is_default;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setCode($value) {
		$this->code = $value;
		return $this;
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
	public function setSortOrder($value) {
		$this->sort_order = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDefaultGroupId($value) {
		$this->default_group_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsDefault($value) {
		$this->is_default = $value;
		return $this;
	}



}