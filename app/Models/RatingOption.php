<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RatingOption
 */
class RatingOption extends Model
{
    protected $table = 'rating_option';

    protected $primaryKey = 'option_id';

	public $timestamps = false;

    protected $fillable = [
        'rating_id',
        'code',
        'value',
        'position'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getRatingId() {
		return $this->rating_id;
	}

	/**
	 * @return mixed
	 */
	public function getCode() {
		return $this->code;
	}

	/**
	 * @return mixed
	 */
	public function getValue() {
		return $this->value;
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
	public function setRatingId($value) {
		$this->rating_id = $value;
		return $this;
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
	public function setValue($value) {
		$this->value = $value;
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