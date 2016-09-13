<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproAmazonTemplateNewProduct
 */
class M2eproAmazonTemplateNewProduct extends Model
{
    protected $table = 'm2epro_amazon_template_new_product';

    public $timestamps = false;

    protected $fillable = [
        'marketplace_id',
        'xsd_hash',
        'node_title',
        'category_path',
        'identifiers',
        'registered_parameter',
        'worldwide_id_mode',
        'worldwide_id_custom_attribute',
        'item_package_quantity_mode',
        'item_package_quantity_custom_value',
        'item_package_quantity_custom_attribute',
        'number_of_items_mode',
        'number_of_items_custom_value',
        'number_of_items_custom_attribute',
        'update_date',
        'create_date',
        'title'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getMarketplaceId() {
		return $this->marketplace_id;
	}

	/**
	 * @return mixed
	 */
	public function getXsdHash() {
		return $this->xsd_hash;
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
	public function getIdentifiers() {
		return $this->identifiers;
	}

	/**
	 * @return mixed
	 */
	public function getRegisteredParameter() {
		return $this->registered_parameter;
	}

	/**
	 * @return mixed
	 */
	public function getWorldwideIdMode() {
		return $this->worldwide_id_mode;
	}

	/**
	 * @return mixed
	 */
	public function getWorldwideIdCustomAttribute() {
		return $this->worldwide_id_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getItemPackageQuantityMode() {
		return $this->item_package_quantity_mode;
	}

	/**
	 * @return mixed
	 */
	public function getItemPackageQuantityCustomValue() {
		return $this->item_package_quantity_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getItemPackageQuantityCustomAttribute() {
		return $this->item_package_quantity_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getNumberOfItemsMode() {
		return $this->number_of_items_mode;
	}

	/**
	 * @return mixed
	 */
	public function getNumberOfItemsCustomValue() {
		return $this->number_of_items_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getNumberOfItemsCustomAttribute() {
		return $this->number_of_items_custom_attribute;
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
	public function setMarketplaceId($value) {
		$this->marketplace_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setXsdHash($value) {
		$this->xsd_hash = $value;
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
	public function setIdentifiers($value) {
		$this->identifiers = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRegisteredParameter($value) {
		$this->registered_parameter = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWorldwideIdMode($value) {
		$this->worldwide_id_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWorldwideIdCustomAttribute($value) {
		$this->worldwide_id_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setItemPackageQuantityMode($value) {
		$this->item_package_quantity_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setItemPackageQuantityCustomValue($value) {
		$this->item_package_quantity_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setItemPackageQuantityCustomAttribute($value) {
		$this->item_package_quantity_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNumberOfItemsMode($value) {
		$this->number_of_items_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNumberOfItemsCustomValue($value) {
		$this->number_of_items_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNumberOfItemsCustomAttribute($value) {
		$this->number_of_items_custom_attribute = $value;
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