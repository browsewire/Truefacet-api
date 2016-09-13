<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayAccountStoreCategory
 */
class M2eproEbayAccountStoreCategory extends Model
{
    protected $table = 'm2epro_ebay_account_store_category';

    public $timestamps = false;

    protected $fillable = [
        'account_id',
        'category_id',
        'parent_id',
        'title',
        'is_leaf',
        'sorder'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAccountId() {
		return $this->account_id;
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
	public function getParentId() {
		return $this->parent_id;
	}

	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @return mixed
	 */
	public function getIsLeaf() {
		return $this->is_leaf;
	}

	/**
	 * @return mixed
	 */
	public function getSorder() {
		return $this->sorder;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setAccountId($value) {
		$this->account_id = $value;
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
	public function setParentId($value) {
		$this->parent_id = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsLeaf($value) {
		$this->is_leaf = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSorder($value) {
		$this->sorder = $value;
		return $this;
	}



}