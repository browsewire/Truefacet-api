<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RanviFeed
 */
class RanviFeed extends Model
{
    protected $table = 'ranvi_feed';

    public $timestamps = false;

    protected $fillable = [
        'vartimestamp'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getVartimestamp() {
		return $this->vartimestamp;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setVartimestamp($value) {
		$this->vartimestamp = $value;
		return $this;
	}



}