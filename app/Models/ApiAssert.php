<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ApiAssert
 */
class ApiAssert extends Model
{
    protected $table = 'api_assert';

    protected $primaryKey = 'assert_id';

	public $timestamps = false;

    protected $fillable = [
        'assert_type',
        'assert_data'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAssertType() {
		return $this->assert_type;
	}

	/**
	 * @return mixed
	 */
	public function getAssertData() {
		return $this->assert_data;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setAssertType($value) {
		$this->assert_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAssertData($value) {
		$this->assert_data = $value;
		return $this;
	}



}