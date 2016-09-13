<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Rating
 */
class Rating extends Model
{
    protected $table = 'rating';

    protected $primaryKey = 'rating_id';

	public $timestamps = false;

    protected $fillable = [
        'entity_id',
        'rating_code',
        'position'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEntityId() {
		return $this->entity_id;
	}

	/**
	 * @return mixed
	 */
	public function getRatingCode() {
		return $this->rating_code;
	}

	/**
	 * @return mixed
	 */
	public function getPosition() {
		return $this->position;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityId($value) {
		$this->entity_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRatingCode($value) {
		$this->rating_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPosition($value) {
		$this->position = $value;
		return $this;
	}



}