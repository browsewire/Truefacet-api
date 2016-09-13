<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatQuoteAddress
 */
class SalesFlatQuoteAddress extends Model
{
    protected $table = 'sales_flat_quote_address';

    protected $primaryKey = 'address_id';

	public $timestamps = true;

    protected $fillable = [
        'quote_id',
        'customer_id',
        'save_in_address_book',
        'customer_address_id',
        'address_type',
        'email',
        'prefix',
        'firstname',
        'middlename',
        'lastname',
        'suffix',
        'company',
        'street',
        'city',
        'region',
        'region_id',
        'postcode',
        'country_id',
        'telephone',
        'fax',
        'same_as_billing',
        'free_shipping',
        'collect_shipping_rates',
        'shipping_method',
        'shipping_description',
        'weight',
        'subtotal',
        'base_subtotal',
        'subtotal_with_discount',
        'base_subtotal_with_discount',
        'tax_amount',
        'base_tax_amount',
        'shipping_amount',
        'base_shipping_amount',
        'shipping_tax_amount',
        'base_shipping_tax_amount',
        'discount_amount',
        'base_discount_amount',
        'grand_total',
        'base_grand_total',
        'customer_notes',
        'applied_taxes',
        'gift_message_id',
        'shipping_discount_amount',
        'base_shipping_discount_amount',
        'subtotal_incl_tax',
        'base_subtotal_total_incl_tax',
        'discount_description',
        'hidden_tax_amount',
        'base_hidden_tax_amount',
        'shipping_hidden_tax_amount',
        'base_shipping_hidden_tax_amnt',
        'shipping_incl_tax',
        'base_shipping_incl_tax',
        'vat_id',
        'vat_is_valid',
        'vat_request_id',
        'vat_request_date',
        'vat_request_success'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getQuoteId() {
		return $this->quote_id;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerId() {
		return $this->customer_id;
	}

	/**
	 * @return mixed
	 */
	public function getSaveInAddressBook() {
		return $this->save_in_address_book;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerAddressId() {
		return $this->customer_address_id;
	}

	/**
	 * @return mixed
	 */
	public function getAddressType() {
		return $this->address_type;
	}

	/**
	 * @return mixed
	 */
	public function getEmail() {
		return $this->email;
	}

	/**
	 * @return mixed
	 */
	public function getPrefix() {
		return $this->prefix;
	}

	/**
	 * @return mixed
	 */
	public function getFirstname() {
		return $this->firstname;
	}

	/**
	 * @return mixed
	 */
	public function getMiddlename() {
		return $this->middlename;
	}

	/**
	 * @return mixed
	 */
	public function getLastname() {
		return $this->lastname;
	}

	/**
	 * @return mixed
	 */
	public function getSuffix() {
		return $this->suffix;
	}

	/**
	 * @return mixed
	 */
	public function getCompany() {
		return $this->company;
	}

	/**
	 * @return mixed
	 */
	public function getStreet() {
		return $this->street;
	}

	/**
	 * @return mixed
	 */
	public function getCity() {
		return $this->city;
	}

	/**
	 * @return mixed
	 */
	public function getRegion() {
		return $this->region;
	}

	/**
	 * @return mixed
	 */
	public function getRegionId() {
		return $this->region_id;
	}

	/**
	 * @return mixed
	 */
	public function getPostcode() {
		return $this->postcode;
	}

	/**
	 * @return mixed
	 */
	public function getCountryId() {
		return $this->country_id;
	}

	/**
	 * @return mixed
	 */
	public function getTelephone() {
		return $this->telephone;
	}

	/**
	 * @return mixed
	 */
	public function getFax() {
		return $this->fax;
	}

	/**
	 * @return mixed
	 */
	public function getSameAsBilling() {
		return $this->same_as_billing;
	}

	/**
	 * @return mixed
	 */
	public function getFreeShipping() {
		return $this->free_shipping;
	}

	/**
	 * @return mixed
	 */
	public function getCollectShippingRates() {
		return $this->collect_shipping_rates;
	}

	/**
	 * @return mixed
	 */
	public function getShippingMethod() {
		return $this->shipping_method;
	}

	/**
	 * @return mixed
	 */
	public function getShippingDescription() {
		return $this->shipping_description;
	}

	/**
	 * @return mixed
	 */
	public function getWeight() {
		return $this->weight;
	}

	/**
	 * @return mixed
	 */
	public function getSubtotal() {
		return $this->subtotal;
	}

	/**
	 * @return mixed
	 */
	public function getBaseSubtotal() {
		return $this->base_subtotal;
	}

	/**
	 * @return mixed
	 */
	public function getSubtotalWithDiscount() {
		return $this->subtotal_with_discount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseSubtotalWithDiscount() {
		return $this->base_subtotal_with_discount;
	}

	/**
	 * @return mixed
	 */
	public function getTaxAmount() {
		return $this->tax_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseTaxAmount() {
		return $this->base_tax_amount;
	}

	/**
	 * @return mixed
	 */
	public function getShippingAmount() {
		return $this->shipping_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingAmount() {
		return $this->base_shipping_amount;
	}

	/**
	 * @return mixed
	 */
	public function getShippingTaxAmount() {
		return $this->shipping_tax_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingTaxAmount() {
		return $this->base_shipping_tax_amount;
	}

	/**
	 * @return mixed
	 */
	public function getDiscountAmount() {
		return $this->discount_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseDiscountAmount() {
		return $this->base_discount_amount;
	}

	/**
	 * @return mixed
	 */
	public function getGrandTotal() {
		return $this->grand_total;
	}

	/**
	 * @return mixed
	 */
	public function getBaseGrandTotal() {
		return $this->base_grand_total;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerNotes() {
		return $this->customer_notes;
	}

	/**
	 * @return mixed
	 */
	public function getAppliedTaxes() {
		return $this->applied_taxes;
	}

	/**
	 * @return mixed
	 */
	public function getGiftMessageId() {
		return $this->gift_message_id;
	}

	/**
	 * @return mixed
	 */
	public function getShippingDiscountAmount() {
		return $this->shipping_discount_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingDiscountAmount() {
		return $this->base_shipping_discount_amount;
	}

	/**
	 * @return mixed
	 */
	public function getSubtotalInclTax() {
		return $this->subtotal_incl_tax;
	}

	/**
	 * @return mixed
	 */
	public function getBaseSubtotalTotalInclTax() {
		return $this->base_subtotal_total_incl_tax;
	}

	/**
	 * @return mixed
	 */
	public function getDiscountDescription() {
		return $this->discount_description;
	}

	/**
	 * @return mixed
	 */
	public function getHiddenTaxAmount() {
		return $this->hidden_tax_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseHiddenTaxAmount() {
		return $this->base_hidden_tax_amount;
	}

	/**
	 * @return mixed
	 */
	public function getShippingHiddenTaxAmount() {
		return $this->shipping_hidden_tax_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingHiddenTaxAmnt() {
		return $this->base_shipping_hidden_tax_amnt;
	}

	/**
	 * @return mixed
	 */
	public function getShippingInclTax() {
		return $this->shipping_incl_tax;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingInclTax() {
		return $this->base_shipping_incl_tax;
	}

	/**
	 * @return mixed
	 */
	public function getVatId() {
		return $this->vat_id;
	}

	/**
	 * @return mixed
	 */
	public function getVatIsValid() {
		return $this->vat_is_valid;
	}

	/**
	 * @return mixed
	 */
	public function getVatRequestId() {
		return $this->vat_request_id;
	}

	/**
	 * @return mixed
	 */
	public function getVatRequestDate() {
		return $this->vat_request_date;
	}

	/**
	 * @return mixed
	 */
	public function getVatRequestSuccess() {
		return $this->vat_request_success;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setQuoteId($value) {
		$this->quote_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerId($value) {
		$this->customer_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSaveInAddressBook($value) {
		$this->save_in_address_book = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerAddressId($value) {
		$this->customer_address_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAddressType($value) {
		$this->address_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEmail($value) {
		$this->email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPrefix($value) {
		$this->prefix = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFirstname($value) {
		$this->firstname = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMiddlename($value) {
		$this->middlename = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLastname($value) {
		$this->lastname = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSuffix($value) {
		$this->suffix = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCompany($value) {
		$this->company = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStreet($value) {
		$this->street = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCity($value) {
		$this->city = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRegion($value) {
		$this->region = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRegionId($value) {
		$this->region_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPostcode($value) {
		$this->postcode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCountryId($value) {
		$this->country_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTelephone($value) {
		$this->telephone = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFax($value) {
		$this->fax = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSameAsBilling($value) {
		$this->same_as_billing = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFreeShipping($value) {
		$this->free_shipping = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCollectShippingRates($value) {
		$this->collect_shipping_rates = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingMethod($value) {
		$this->shipping_method = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingDescription($value) {
		$this->shipping_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeight($value) {
		$this->weight = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubtotal($value) {
		$this->subtotal = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseSubtotal($value) {
		$this->base_subtotal = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubtotalWithDiscount($value) {
		$this->subtotal_with_discount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseSubtotalWithDiscount($value) {
		$this->base_subtotal_with_discount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxAmount($value) {
		$this->tax_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseTaxAmount($value) {
		$this->base_tax_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingAmount($value) {
		$this->shipping_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingAmount($value) {
		$this->base_shipping_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingTaxAmount($value) {
		$this->shipping_tax_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingTaxAmount($value) {
		$this->base_shipping_tax_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDiscountAmount($value) {
		$this->discount_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseDiscountAmount($value) {
		$this->base_discount_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGrandTotal($value) {
		$this->grand_total = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseGrandTotal($value) {
		$this->base_grand_total = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerNotes($value) {
		$this->customer_notes = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAppliedTaxes($value) {
		$this->applied_taxes = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGiftMessageId($value) {
		$this->gift_message_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingDiscountAmount($value) {
		$this->shipping_discount_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingDiscountAmount($value) {
		$this->base_shipping_discount_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubtotalInclTax($value) {
		$this->subtotal_incl_tax = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseSubtotalTotalInclTax($value) {
		$this->base_subtotal_total_incl_tax = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDiscountDescription($value) {
		$this->discount_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHiddenTaxAmount($value) {
		$this->hidden_tax_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseHiddenTaxAmount($value) {
		$this->base_hidden_tax_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingHiddenTaxAmount($value) {
		$this->shipping_hidden_tax_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingHiddenTaxAmnt($value) {
		$this->base_shipping_hidden_tax_amnt = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingInclTax($value) {
		$this->shipping_incl_tax = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingInclTax($value) {
		$this->base_shipping_incl_tax = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVatId($value) {
		$this->vat_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVatIsValid($value) {
		$this->vat_is_valid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVatRequestId($value) {
		$this->vat_request_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVatRequestDate($value) {
		$this->vat_request_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVatRequestSuccess($value) {
		$this->vat_request_success = $value;
		return $this;
	}



}