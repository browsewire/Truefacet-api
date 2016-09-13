<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RatingEntity
 */
class RatingEntity extends Model
{
    protected $table = 'rating_entity';

    protected $primaryKey = 'entity_id';

	public $timestamps = false;

    protected $fillable = [
        'entity_code'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEntityCode() {
		return $this->entity_code;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityCode($value) {
		$this->entity_code = $value;
		return $this;
	}



}