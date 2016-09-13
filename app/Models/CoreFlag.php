<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreFlag
 */
class CoreFlag extends Model
{
    protected $table = 'core_flag';

    protected $primaryKey = 'flag_id';

	public $timestamps = false;

    protected $fillable = [
        'flag_code',
        'state',
        'flag_data',
        'last_update'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getFlagCode() {
		return $this->flag_code;
	}

	/**
	 * @return mixed
	 */
	public function getState() {
		return $this->state;
	}

	/**
	 * @return mixed
	 */
	public function getFlagData() {
		return $this->flag_data;
	}

	/**
	 * @return mixed
	 */
	public function getLastUpdate() {
		return $this->last_update;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setFlagCode($value) {
		$this->flag_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setState($value) {
		$this->state = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFlagData($value) {
		$this->flag_data = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLastUpdate($value) {
		$this->last_update = $value;
		return $this;
	}



}