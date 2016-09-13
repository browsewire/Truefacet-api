<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproMigrationV6
 */
class M2eproMigrationV6 extends Model
{
    protected $table = 'm2epro_migration_v6';

    public $timestamps = false;

    protected $fillable = [
        'component',
        'group',
        'data'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getComponent() {
		return $this->component;
	}

	/**
	 * @return mixed
	 */
	public function getGroup() {
		return $this->group;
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
	public function setComponent($value) {
		$this->component = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGroup($value) {
		$this->group = $value;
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