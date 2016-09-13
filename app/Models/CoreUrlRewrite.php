<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreUrlRewrite
 */
class CoreUrlRewrite extends Model
{
    protected $table = 'core_url_rewrite';

    protected $primaryKey = 'url_rewrite_id';

	public $timestamps = false;

    protected $fillable = [
        'store_id',
        'category_id',
        'product_id',
        'id_path',
        'request_path',
        'target_path',
        'is_system',
        'options',
        'description'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getCategoryId() {
		return $this->category_id;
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
	public function getIdPath() {
		return $this->id_path;
	}

	/**
	 * @return mixed
	 */
	public function getRequestPath() {
		return $this->request_path;
	}

	/**
	 * @return mixed
	 */
	public function getTargetPath() {
		return $this->target_path;
	}

	/**
	 * @return mixed
	 */
	public function getIsSystem() {
		return $this->is_system;
	}

	/**
	 * @return mixed
	 */
	public function getOptions() {
		return $this->options;
	}

	/**
	 * @return mixed
	 */
	public function getDescription() {
		return $this->description;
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
	public function setCategoryId($value) {
		$this->category_id = $value;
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
	public function setIdPath($value) {
		$this->id_path = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRequestPath($value) {
		$this->request_path = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTargetPath($value) {
		$this->target_path = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsSystem($value) {
		$this->is_system = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOptions($value) {
		$this->options = $value;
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



}