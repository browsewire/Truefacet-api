<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayListingProduct
 */
class M2eproEbayListingProduct extends Model
{
    protected $table = 'm2epro_ebay_listing_product';

    protected $primaryKey = 'listing_product_id';

	public $timestamps = false;

    protected $fillable = [
        'template_category_id',
        'template_other_category_id',
        'ebay_item_id',
        'online_sku',
        'online_title',
        'online_start_price',
        'online_reserve_price',
        'online_buyitnow_price',
        'online_qty',
        'online_qty_sold',
        'online_bids',
        'online_category',
        'start_date',
        'end_date',
        'template_payment_mode',
        'template_payment_id',
        'template_payment_custom_id',
        'template_payment_policy_id',
        'template_shipping_mode',
        'template_shipping_id',
        'template_shipping_custom_id',
        'template_shipping_policy_id',
        'template_return_mode',
        'template_return_id',
        'template_return_custom_id',
        'template_return_policy_id',
        'template_description_mode',
        'template_description_id',
        'template_description_custom_id',
        'template_selling_format_mode',
        'template_selling_format_id',
        'template_selling_format_custom_id',
        'template_synchronization_mode',
        'template_synchronization_id',
        'template_synchronization_custom_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTemplateCategoryId() {
		return $this->template_category_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateOtherCategoryId() {
		return $this->template_other_category_id;
	}

	/**
	 * @return mixed
	 */
	public function getEbayItemId() {
		return $this->ebay_item_id;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineSku() {
		return $this->online_sku;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineTitle() {
		return $this->online_title;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineStartPrice() {
		return $this->online_start_price;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineReservePrice() {
		return $this->online_reserve_price;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineBuyitnowPrice() {
		return $this->online_buyitnow_price;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineQty() {
		return $this->online_qty;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineQtySold() {
		return $this->online_qty_sold;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineBids() {
		return $this->online_bids;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineCategory() {
		return $this->online_category;
	}

	/**
	 * @return mixed
	 */
	public function getStartDate() {
		return $this->start_date;
	}

	/**
	 * @return mixed
	 */
	public function getEndDate() {
		return $this->end_date;
	}

	/**
	 * @return mixed
	 */
	public function getTemplatePaymentMode() {
		return $this->template_payment_mode;
	}

	/**
	 * @return mixed
	 */
	public function getTemplatePaymentId() {
		return $this->template_payment_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplatePaymentCustomId() {
		return $this->template_payment_custom_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplatePaymentPolicyId() {
		return $this->template_payment_policy_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateShippingMode() {
		return $this->template_shipping_mode;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateShippingId() {
		return $this->template_shipping_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateShippingCustomId() {
		return $this->template_shipping_custom_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateShippingPolicyId() {
		return $this->template_shipping_policy_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateReturnMode() {
		return $this->template_return_mode;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateReturnId() {
		return $this->template_return_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateReturnCustomId() {
		return $this->template_return_custom_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateReturnPolicyId() {
		return $this->template_return_policy_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateDescriptionMode() {
		return $this->template_description_mode;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateDescriptionId() {
		return $this->template_description_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateDescriptionCustomId() {
		return $this->template_description_custom_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateSellingFormatMode() {
		return $this->template_selling_format_mode;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateSellingFormatId() {
		return $this->template_selling_format_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateSellingFormatCustomId() {
		return $this->template_selling_format_custom_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateSynchronizationMode() {
		return $this->template_synchronization_mode;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateSynchronizationId() {
		return $this->template_synchronization_id;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateSynchronizationCustomId() {
		return $this->template_synchronization_custom_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateCategoryId($value) {
		$this->template_category_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateOtherCategoryId($value) {
		$this->template_other_category_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEbayItemId($value) {
		$this->ebay_item_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineSku($value) {
		$this->online_sku = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineTitle($value) {
		$this->online_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineStartPrice($value) {
		$this->online_start_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineReservePrice($value) {
		$this->online_reserve_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineBuyitnowPrice($value) {
		$this->online_buyitnow_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineQty($value) {
		$this->online_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineQtySold($value) {
		$this->online_qty_sold = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineBids($value) {
		$this->online_bids = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineCategory($value) {
		$this->online_category = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStartDate($value) {
		$this->start_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEndDate($value) {
		$this->end_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplatePaymentMode($value) {
		$this->template_payment_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplatePaymentId($value) {
		$this->template_payment_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplatePaymentCustomId($value) {
		$this->template_payment_custom_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplatePaymentPolicyId($value) {
		$this->template_payment_policy_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateShippingMode($value) {
		$this->template_shipping_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateShippingId($value) {
		$this->template_shipping_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateShippingCustomId($value) {
		$this->template_shipping_custom_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateShippingPolicyId($value) {
		$this->template_shipping_policy_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateReturnMode($value) {
		$this->template_return_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateReturnId($value) {
		$this->template_return_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateReturnCustomId($value) {
		$this->template_return_custom_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateReturnPolicyId($value) {
		$this->template_return_policy_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateDescriptionMode($value) {
		$this->template_description_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateDescriptionId($value) {
		$this->template_description_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateDescriptionCustomId($value) {
		$this->template_description_custom_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateSellingFormatMode($value) {
		$this->template_selling_format_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateSellingFormatId($value) {
		$this->template_selling_format_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateSellingFormatCustomId($value) {
		$this->template_selling_format_custom_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateSynchronizationMode($value) {
		$this->template_synchronization_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateSynchronizationId($value) {
		$this->template_synchronization_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateSynchronizationCustomId($value) {
		$this->template_synchronization_custom_id = $value;
		return $this;
	}



}