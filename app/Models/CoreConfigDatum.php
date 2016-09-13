<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreConfigData
 */
class CoreConfigData extends Model
{
    protected $table = 'core_config_data';

    protected $primaryKey = 'config_id';

	public $timestamps = false;

    protected $fillable = [
        'scope',
        'scope_id',
        'path',
        'value'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getScope() {
		return $this->scope;
	}

	/**
	 * @return mixed
	 */
	public function getScopeId() {
		return $this->scope_id;
	}

	/**
	 * @return mixed
	 */
	public function getPath() {
		return $this->path;
	}

	/**
	 * @return mixed
	 */
	public function getValue() {
		return $this->value;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setScope($value) {
		$this->scope = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setScopeId($value) {
		$this->scope_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPath($value) {
		$this->path = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValue($value) {
		$this->value = $value;
		return $this;
	}



}