<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproBuyTemplateNewProduct
 */
class M2eproBuyTemplateNewProduct extends Model
{
    protected $table = 'm2epro_buy_template_new_product';

    public $timestamps = false;

    protected $fillable = [
        'category_id',
        'node_title',
        'category_path',
        'update_date',
        'create_date',
        'title'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCategoryId() {
		return $this->category_id;
	}

	/**
	 * @return mixed
	 */
	public function getNodeTitle() {
		return $this->node_title;
	}

	/**
	 * @return mixed
	 */
	public function getCategoryPath() {
		return $this->category_path;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateDate() {
		return $this->update_date;
	}

	/**
	 * @return mixed
	 */
	public function getCreateDate() {
		return $this->create_date;
	}

	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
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
	public function setNodeTitle($value) {
		$this->node_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategoryPath($value) {
		$this->category_path = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateDate($value) {
		$this->update_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreateDate($value) {
		$this->create_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTitle($value) {
		$this->title = $value;
		return $this;
	}



}