<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayDictionaryMarketplace
 */
class M2eproEbayDictionaryMarketplace extends Model
{
    protected $table = 'm2epro_ebay_dictionary_marketplace';

    public $timestamps = false;

    protected $fillable = [
        'marketplace_id',
        'client_categories_version',
        'server_categories_version',
        'dispatch',
        'packages',
        'return_policy',
        'listing_features',
        'payments',
        'shipping_locations',
        'shipping_locations_exclude',
        'categories_features_defaults',
        'tax_categories',
        'charities'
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
	public function getClientCategoriesVersion() {
		return $this->client_categories_version;
	}

	/**
	 * @return mixed
	 */
	public function getServerCategoriesVersion() {
		return $this->server_categories_version;
	}

	/**
	 * @return mixed
	 */
	public function getDispatch() {
		return $this->dispatch;
	}

	/**
	 * @return mixed
	 */
	public function getPackages() {
		return $this->packages;
	}

	/**
	 * @return mixed
	 */
	public function getReturnPolicy() {
		return $this->return_policy;
	}

	/**
	 * @return mixed
	 */
	public function getListingFeatures() {
		return $this->listing_features;
	}

	/**
	 * @return mixed
	 */
	public function getPayments() {
		return $this->payments;
	}

	/**
	 * @return mixed
	 */
	public function getShippingLocations() {
		return $this->shipping_locations;
	}

	/**
	 * @return mixed
	 */
	public function getShippingLocationsExclude() {
		return $this->shipping_locations_exclude;
	}

	/**
	 * @return mixed
	 */
	public function getCategoriesFeaturesDefaults() {
		return $this->categories_features_defaults;
	}

	/**
	 * @return mixed
	 */
	public function getTaxCategories() {
		return $this->tax_categories;
	}

	/**
	 * @return mixed
	 */
	public function getCharities() {
		return $this->charities;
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
	public function setClientCategoriesVersion($value) {
		$this->client_categories_version = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setServerCategoriesVersion($value) {
		$this->server_categories_version = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDispatch($value) {
		$this->dispatch = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPackages($value) {
		$this->packages = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReturnPolicy($value) {
		$this->return_policy = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setListingFeatures($value) {
		$this->listing_features = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPayments($value) {
		$this->payments = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingLocations($value) {
		$this->shipping_locations = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingLocationsExclude($value) {
		$this->shipping_locations_exclude = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategoriesFeaturesDefaults($value) {
		$this->categories_features_defaults = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxCategories($value) {
		$this->tax_categories = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCharities($value) {
		$this->charities = $value;
		return $this;
	}



}