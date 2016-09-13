<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreResource
 */
class CoreResource extends Model
{
    protected $table = 'core_resource';

    protected $primaryKey = 'code';

	public $timestamps = false;

    protected $fillable = [
        'version',
        'data_version'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getVersion() {
		return $this->version;
	}

	/**
	 * @return mixed
	 */
	public function getDataVersion() {
		return $this->data_version;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setVersion($value) {
		$this->version = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDataVersion($value) {
		$this->data_version = $value;
		return $this;
	}



}