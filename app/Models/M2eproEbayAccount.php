<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayAccount
 */
class M2eproEbayAccount extends Model
{
    protected $table = 'm2epro_ebay_account';

    protected $primaryKey = 'account_id';

	public $timestamps = false;

    protected $fillable = [
        'mode',
        'server_hash',
        'token_session',
        'token_expired_date',
        'marketplaces_data',
        'other_listings_synchronization',
        'other_listings_mapping_mode',
        'other_listings_mapping_settings',
        'other_listings_synchronization_mapped_items_mode',
        'other_listings_last_synchronization',
        'feedbacks_receive',
        'feedbacks_auto_response',
        'feedbacks_auto_response_only_positive',
        'feedbacks_last_used_id',
        'ebay_store_title',
        'ebay_store_url',
        'ebay_store_subscription_level',
        'ebay_store_description',
        'ebay_info',
        'ebay_shipping_discount_profiles',
        'orders_mode',
        'orders_last_synchronization',
        'magento_orders_settings',
        'messages_receive'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getMode() {
		return $this->mode;
	}

	/**
	 * @return mixed
	 */
	public function getServerHash() {
		return $this->server_hash;
	}

	/**
	 * @return mixed
	 */
	public function getTokenSession() {
		return $this->token_session;
	}

	/**
	 * @return mixed
	 */
	public function getTokenExpiredDate() {
		return $this->token_expired_date;
	}

	/**
	 * @return mixed
	 */
	public function getMarketplacesData() {
		return $this->marketplaces_data;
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
	public function getOtherListingsSynchronizationMappedItemsMode() {
		return $this->other_listings_synchronization_mapped_items_mode;
	}

	/**
	 * @return mixed
	 */
	public function getOtherListingsLastSynchronization() {
		return $this->other_listings_last_synchronization;
	}

	/**
	 * @return mixed
	 */
	public function getFeedbacksReceive() {
		return $this->feedbacks_receive;
	}

	/**
	 * @return mixed
	 */
	public function getFeedbacksAutoResponse() {
		return $this->feedbacks_auto_response;
	}

	/**
	 * @return mixed
	 */
	public function getFeedbacksAutoResponseOnlyPositive() {
		return $this->feedbacks_auto_response_only_positive;
	}

	/**
	 * @return mixed
	 */
	public function getFeedbacksLastUsedId() {
		return $this->feedbacks_last_used_id;
	}

	/**
	 * @return mixed
	 */
	public function getEbayStoreTitle() {
		return $this->ebay_store_title;
	}

	/**
	 * @return mixed
	 */
	public function getEbayStoreUrl() {
		return $this->ebay_store_url;
	}

	/**
	 * @return mixed
	 */
	public function getEbayStoreSubscriptionLevel() {
		return $this->ebay_store_subscription_level;
	}

	/**
	 * @return mixed
	 */
	public function getEbayStoreDescription() {
		return $this->ebay_store_description;
	}

	/**
	 * @return mixed
	 */
	public function getEbayInfo() {
		return $this->ebay_info;
	}

	/**
	 * @return mixed
	 */
	public function getEbayShippingDiscountProfiles() {
		return $this->ebay_shipping_discount_profiles;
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
	public function getMessagesReceive() {
		return $this->messages_receive;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setMode($value) {
		$this->mode = $value;
		return $this;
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
	public function setTokenSession($value) {
		$this->token_session = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTokenExpiredDate($value) {
		$this->token_expired_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMarketplacesData($value) {
		$this->marketplaces_data = $value;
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
	public function setOtherListingsSynchronizationMappedItemsMode($value) {
		$this->other_listings_synchronization_mapped_items_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOtherListingsLastSynchronization($value) {
		$this->other_listings_last_synchronization = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFeedbacksReceive($value) {
		$this->feedbacks_receive = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFeedbacksAutoResponse($value) {
		$this->feedbacks_auto_response = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFeedbacksAutoResponseOnlyPositive($value) {
		$this->feedbacks_auto_response_only_positive = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFeedbacksLastUsedId($value) {
		$this->feedbacks_last_used_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEbayStoreTitle($value) {
		$this->ebay_store_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEbayStoreUrl($value) {
		$this->ebay_store_url = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEbayStoreSubscriptionLevel($value) {
		$this->ebay_store_subscription_level = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEbayStoreDescription($value) {
		$this->ebay_store_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEbayInfo($value) {
		$this->ebay_info = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEbayShippingDiscountProfiles($value) {
		$this->ebay_shipping_discount_profiles = $value;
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
	public function setMessagesReceive($value) {
		$this->messages_receive = $value;
		return $this;
	}



}