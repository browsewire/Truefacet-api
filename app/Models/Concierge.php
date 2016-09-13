<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Concierge
 */
class Concierge extends Model
{
    protected $table = 'concierge';

    public $timestamps = false;

    protected $fillable = [
        'parent_category_type',
        'category',
        'brand',
        'description',
        'email',
        'mobile'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getParentCategoryType() {
		return $this->parent_category_type;
	}

	/**
	 * @return mixed
	 */
	public function getCategory() {
		return $this->category;
	}

	/**
	 * @return mixed
	 */
	public function getBrand() {
		return $this->brand;
	}

	/**
	 * @return mixed
	 */
	public function getDescription() {
		return $this->description;
	}

	/**
	 * @return mixed
	 */
	public function getEmail() {
		return $this->email;
	}

	/**
	 * @return mixed
	 */
	public function getMobile() {
		return $this->mobile;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setParentCategoryType($value) {
		$this->parent_category_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategory($value) {
		$this->category = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrand($value) {
		$this->brand = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDescription($value) {
		$this->description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEmail($value) {
		$this->email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMobile($value) {
		$this->mobile = $value;
		return $this;
	}



}