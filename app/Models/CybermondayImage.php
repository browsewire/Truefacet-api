<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CybermondayImage
 */
class CybermondayImage extends Model
{
    protected $table = 'cybermonday_image';

    public $timestamps = false;

    protected $fillable = [
        'img',
        'pair_id',
        'is_correct',
        'is_active'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getImg() {
		return $this->img;
	}

	/**
	 * @return mixed
	 */
	public function getPairId() {
		return $this->pair_id;
	}

	/**
	 * @return mixed
	 */
	public function getIsCorrect() {
		return $this->is_correct;
	}

	/**
	 * @return mixed
	 */
	public function getIsActive() {
		return $this->is_active;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setImg($value) {
		$this->img = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPairId($value) {
		$this->pair_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsCorrect($value) {
		$this->is_correct = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsActive($value) {
		$this->is_active = $value;
		return $this;
	}



}