<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproListing
 */
class M2eproListing extends Model
{
    protected $table = 'm2epro_listing';

    public $timestamps = false;

    protected $fillable = [
        'account_id',
        'marketplace_id',
        'title',
        'store_id',
        'products_total_count',
        'products_active_count',
        'products_inactive_count',
        'items_active_count',
        'source_products',
        'categories_add_action',
        'categories_delete_action',
        'additional_data',
        'component_mode',
        'update_date',
        'create_date'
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
	public function getMarketplaceId() {
		return $this->marketplace_id;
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
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getProductsTotalCount() {
		return $this->products_total_count;
	}

	/**
	 * @return mixed
	 */
	public function getProductsActiveCount() {
		return $this->products_active_count;
	}

	/**
	 * @return mixed
	 */
	public function getProductsInactiveCount() {
		return $this->products_inactive_count;
	}

	/**
	 * @return mixed
	 */
	public function getItemsActiveCount() {
		return $this->items_active_count;
	}

	/**
	 * @return mixed
	 */
	public function getSourceProducts() {
		return $this->source_products;
	}

	/**
	 * @return mixed
	 */
	public function getCategoriesAddAction() {
		return $this->categories_add_action;
	}

	/**
	 * @return mixed
	 */
	public function getCategoriesDeleteAction() {
		return $this->categories_delete_action;
	}

	/**
	 * @return mixed
	 */
	public function getAdditionalData() {
		return $this->additional_data;
	}

	/**
	 * @return mixed
	 */
	public function getComponentMode() {
		return $this->component_mode;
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
	public function setMarketplaceId($value) {
		$this->marketplace_id = $value;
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
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductsTotalCount($value) {
		$this->products_total_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductsActiveCount($value) {
		$this->products_active_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductsInactiveCount($value) {
		$this->products_inactive_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setItemsActiveCount($value) {
		$this->items_active_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSourceProducts($value) {
		$this->source_products = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategoriesAddAction($value) {
		$this->categories_add_action = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategoriesDeleteAction($value) {
		$this->categories_delete_action = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdditionalData($value) {
		$this->additional_data = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setComponentMode($value) {
		$this->component_mode = $value;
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



}