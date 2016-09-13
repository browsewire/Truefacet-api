<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproBuyAccount
 */
class M2eproBuyAccount extends Model
{
    protected $table = 'm2epro_buy_account';

    protected $primaryKey = 'account_id';

	public $timestamps = false;

    protected $fillable = [
        'server_hash',
        'web_login',
        'ftp_login',
        'ftp_new_sku_access',
        'ftp_inventory_access',
        'ftp_orders_access',
        'related_store_id',
        'other_listings_synchronization',
        'other_listings_first_synchronization',
        'other_listings_mapping_mode',
        'other_listings_mapping_settings',
        'other_listings_move_mode',
        'other_listings_move_settings',
        'other_listings_update_titles_settings',
        'orders_mode',
        'orders_last_synchronization',
        'magento_orders_settings',
        'info'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getServerHash() {
		return $this->server_hash;
	}

	/**
	 * @return mixed
	 */
	public function getWebLogin() {
		return $this->web_login;
	}

	/**
	 * @return mixed
	 */
	public function getFtpLogin() {
		return $this->ftp_login;
	}

	/**
	 * @return mixed
	 */
	public function getFtpNewSkuAccess() {
		return $this->ftp_new_sku_access;
	}

	/**
	 * @return mixed
	 */
	public function getFtpInventoryAccess() {
		return $this->ftp_inventory_access;
	}

	/**
	 * @return mixed
	 */
	public function getFtpOrdersAccess() {
		return $this->ftp_orders_access;
	}

	/**
	 * @return mixed
	 */
	public function getRelatedStoreId() {
		return $this->related_store_id;
	}

	/**
	 * @return mixed
	 */
	public function getOtherListingsSynchronization() {
		return $this->other_listings_synchronization;
	}

	/**
	 * @return mixed
	 */
	public function getOtherListingsFirstSynchronization() {
		return $this->other_listings_first_synchronization;
	}

	/**
	 * @return mixed
	 */
	public function getOtherListingsMappingMode() {
		return $this->other_listings_mapping_mode;
	}

	/**
	 * @return mixed
	 */
	public function getOtherListingsMappingSettings() {
		return $this->other_listings_mapping_settings;
	}

	/**
	 * @return mixed
	 */
	public function getOtherListingsMoveMode() {
		return $this->other_listings_move_mode;
	}

	/**
	 * @return mixed
	 */
	public function getOtherListingsMoveSettings() {
		return $this->other_listings_move_settings;
	}

	/**
	 * @return mixed
	 */
	public function getOtherListingsUpdateTitlesSettings() {
		return $this->other_listings_update_titles_settings;
	}

	/**
	 * @return mixed
	 */
	public function getOrdersMode() {
		return $this->orders_mode;
	}

	/**
	 * @return mixed
	 */
	public function getOrdersLastSynchronization() {
		return $this->orders_last_synchronization;
	}

	/**
	 * @return mixed
	 */
	public function getMagentoOrdersSettings() {
		return $this->magento_orders_settings;
	}

	/**
	 * @return mixed
	 */
	public function getInfo() {
		return $this->info;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setServerHash($value) {
		$this->server_hash = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWebLogin($value) {
		$this->web_login = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFtpLogin($value) {
		$this->ftp_login = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFtpNewSkuAccess($value) {
		$this->ftp_new_sku_access = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFtpInventoryAccess($value) {
		$this->ftp_inventory_access = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFtpOrdersAccess($value) {
		$this->ftp_orders_access = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRelatedStoreId($value) {
		$this->related_store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOtherListingsSynchronization($value) {
		$this->other_listings_synchronization = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOtherListingsFirstSynchronization($value) {
		$this->other_listings_first_synchronization = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOtherListingsMappingMode($value) {
		$this->other_listings_mapping_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOtherListingsMappingSettings($value) {
		$this->other_listings_mapping_settings = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOtherListingsMoveMode($value) {
		$this->other_listings_move_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOtherListingsMoveSettings($value) {
		$this->other_listings_move_settings = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOtherListingsUpdateTitlesSettings($value) {
		$this->other_listings_update_titles_settings = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrdersMode($value) {
		$this->orders_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrdersLastSynchronization($value) {
		$this->orders_last_synchronization = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMagentoOrdersSettings($value) {
		$this->magento_orders_settings = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInfo($value) {
		$this->info = $value;
		return $this;
	}



}