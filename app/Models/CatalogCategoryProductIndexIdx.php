<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogCategoryProductIndexIdx
 */
class CatalogCategoryProductIndexIdx extends Model
{
    protected $table = 'catalog_category_product_index_idx';

    public $timestamps = false;

    protected $fillable = [
        'category_id',
        'product_id',
        'position',
        'is_parent',
        'store_id',
        'visibility'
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
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getPosition() {
		return $this->position;
	}

	/**
	 * @return mixed
	 */
	public function getIsParent() {
		return $this->is_parent;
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
	public function getVisibility() {
		return $this->visibility;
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
	public function setPosition($value) {
		$this->position = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsParent($value) {
		$this->is_parent = $value;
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
	public function setVisibility($value) {
		$this->visibility = $value;
		return $this;
	}



}