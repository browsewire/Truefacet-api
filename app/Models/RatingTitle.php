<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RatingTitle
 */
class RatingTitle extends Model
{
    protected $table = 'rating_title';

    public $timestamps = false;

    protected $fillable = [
        'rating_id',
        'store_id',
        'value'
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
	public function getStoreId() {
		return $this->store_id;
	}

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
	public function setRatingId($value) {
		$this->rating_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreId($value) {
		$this->store_id = $value;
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



}