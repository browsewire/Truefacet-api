<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductQuickQa
 */
class ProductQuickQa extends Model
{
    protected $table = 'product_quick_qa';

    public $timestamps = false;

    protected $fillable = [
        'username',
        'product_id',
        'status',
        'date',
        'approved_by'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getUsername() {
		return $this->username;
	}

	/**
	 * @return mixed
	 */
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
	}

	/**
	 * @return mixed
	 */
	public function getDate() {
		return $this->date;
	}

	/**
	 * @return mixed
	 */
	public function getApprovedBy() {
		return $this->approved_by;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setUsername($value) {
		$this->username = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductId($value) {
		$this->product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDate($value) {
		$this->date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setApprovedBy($value) {
		$this->approved_by = $value;
		return $this;
	}



}