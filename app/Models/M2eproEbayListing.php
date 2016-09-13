<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayListing
 */
class M2eproEbayListing extends Model
{
    protected $table = 'm2epro_ebay_listing';

    protected $primaryKey = 'listing_id';

	public $timestamps = false;

    protected $fillable = [
        'products_sold_count',
        'items_sold_count',
        'auto_mode',
        'auto_global_adding_mode',
        'auto_global_adding_template_category_id',
        'auto_global_adding_template_other_category_id',
        'auto_website_adding_mode',
        'auto_website_adding_template_category_id',
        'auto_website_adding_template_other_category_id',
        'auto_website_deleting_mode',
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
        'template_synchronization_custom_id',
        'product_add_ids'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getProductsSoldCount() {
		return $this->products_sold_count;
	}

	/**
	 * @return mixed
	 */
	public function getItemsSoldCount() {
		return $this->items_sold_count;
	}

	/**
	 * @return mixed
	 */
	public function getAutoMode() {
		return $this->auto_mode;
	}

	/**
	 * @return mixed
	 */
	public function getAutoGlobalAddingMode() {
		return $this->auto_global_adding_mode;
	}

	/**
	 * @return mixed
	 */
	public function getAutoGlobalAddingTemplateCategoryId() {
		return $this->auto_global_adding_template_category_id;
	}

	/**
	 * @return mixed
	 */
	public function getAutoGlobalAddingTemplateOtherCategoryId() {
		return $this->auto_global_adding_template_other_category_id;
	}

	/**
	 * @return mixed
	 */
	public function getAutoWebsiteAddingMode() {
		return $this->auto_website_adding_mode;
	}

	/**
	 * @return mixed
	 */
	public function getAutoWebsiteAddingTemplateCategoryId() {
		return $this->auto_website_adding_template_category_id;
	}

	/**
	 * @return mixed
	 */
	public function getAutoWebsiteAddingTemplateOtherCategoryId() {
		return $this->auto_website_adding_template_other_category_id;
	}

	/**
	 * @return mixed
	 */
	public function getAutoWebsiteDeletingMode() {
		return $this->auto_website_deleting_mode;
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
	 * @return mixed
	 */
	public function getProductAddIds() {
		return $this->product_add_ids;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductsSoldCount($value) {
		$this->products_sold_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setItemsSoldCount($value) {
		$this->items_sold_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAutoMode($value) {
		$this->auto_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAutoGlobalAddingMode($value) {
		$this->auto_global_adding_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAutoGlobalAddingTemplateCategoryId($value) {
		$this->auto_global_adding_template_category_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAutoGlobalAddingTemplateOtherCategoryId($value) {
		$this->auto_global_adding_template_other_category_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAutoWebsiteAddingMode($value) {
		$this->auto_website_adding_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAutoWebsiteAddingTemplateCategoryId($value) {
		$this->auto_website_adding_template_category_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAutoWebsiteAddingTemplateOtherCategoryId($value) {
		$this->auto_website_adding_template_other_category_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAutoWebsiteDeletingMode($value) {
		$this->auto_website_deleting_mode = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductAddIds($value) {
		$this->product_add_ids = $value;
		return $this;
	}



}