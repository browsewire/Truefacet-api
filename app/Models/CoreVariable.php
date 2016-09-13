<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreVariable
 */
class CoreVariable extends Model
{
    protected $table = 'core_variable';

    protected $primaryKey = 'variable_id';

	public $timestamps = false;

    protected $fillable = [
        'code',
        'name'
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



}