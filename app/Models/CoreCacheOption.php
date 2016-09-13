<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreCacheOption
 */
class CoreCacheOption extends Model
{
    protected $table = 'core_cache_option';

    protected $primaryKey = 'code';

	public $timestamps = false;

    protected $fillable = [
        'value'
    ];

    protected $guarded = [];

    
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
	public function setValue($value) {
		$this->value = $value;
		return $this;
	}



}