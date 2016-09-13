<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesOrderAggregatedUpdated
 */
class SalesOrderAggregatedUpdated extends Model
{
    protected $table = 'sales_order_aggregated_updated';

    public $timestamps = false;

    protected $fillable = [
        'period',
        'store_id',
        'order_status',
        'orders_count',
        'total_qty_ordered',
        'total_qty_invoiced',
        'total_income_amount',
        'total_revenue_amount',
        'total_profit_amount',
        'total_invoiced_amount',
        'total_canceled_amount',
        'total_paid_amount',
        'total_refunded_amount',
        'total_tax_amount',
        'total_tax_amount_actual',
        'total_shipping_amount',
        'total_shipping_amount_actual',
        'total_discount_amount',
        'total_discount_amount_actual'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getPeriod() {
		return $this->period;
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
	public function getOrderStatus() {
		return $this->order_status;
	}

	/**
	 * @return mixed
	 */
	public function getOrdersCount() {
		return $this->orders_count;
	}

	/**
	 * @return mixed
	 */
	public function getTotalQtyOrdered() {
		return $this->total_qty_ordered;
	}

	/**
	 * @return mixed
	 */
	public function getTotalQtyInvoiced() {
		return $this->total_qty_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getTotalIncomeAmount() {
		return $this->total_income_amount;
	}

	/**
	 * @return mixed
	 */
	public function getTotalRevenueAmount() {
		return $this->total_revenue_amount;
	}

	/**
	 * @return mixed
	 */
	public function getTotalProfitAmount() {
		return $this->total_profit_amount;
	}

	/**
	 * @return mixed
	 */
	public function getTotalInvoicedAmount() {
		return $this->total_invoiced_amount;
	}

	/**
	 * @return mixed
	 */
	public function getTotalCanceledAmount() {
		return $this->total_canceled_amount;
	}

	/**
	 * @return mixed
	 */
	public function getTotalPaidAmount() {
		return $this->total_paid_amount;
	}

	/**
	 * @return mixed
	 */
	public function getTotalRefundedAmount() {
		return $this->total_refunded_amount;
	}

	/**
	 * @return mixed
	 */
	public function getTotalTaxAmount() {
		return $this->total_tax_amount;
	}

	/**
	 * @return mixed
	 */
	public function getTotalTaxAmountActual() {
		return $this->total_tax_amount_actual;
	}

	/**
	 * @return mixed
	 */
	public function getTotalShippingAmount() {
		return $this->total_shipping_amount;
	}

	/**
	 * @return mixed
	 */
	public function getTotalShippingAmountActual() {
		return $this->total_shipping_amount_actual;
	}

	/**
	 * @return mixed
	 */
	public function getTotalDiscountAmount() {
		return $this->total_discount_amount;
	}

	/**
	 * @return mixed
	 */
	public function getTotalDiscountAmountActual() {
		return $this->total_discount_amount_actual;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setPeriod($value) {
		$this->period = $value;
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
	public function setOrderStatus($value) {
		$this->order_status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrdersCount($value) {
		$this->orders_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalQtyOrdered($value) {
		$this->total_qty_ordered = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalQtyInvoiced($value) {
		$this->total_qty_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalIncomeAmount($value) {
		$this->total_income_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalRevenueAmount($value) {
		$this->total_revenue_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalProfitAmount($value) {
		$this->total_profit_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalInvoicedAmount($value) {
		$this->total_invoiced_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalCanceledAmount($value) {
		$this->total_canceled_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalPaidAmount($value) {
		$this->total_paid_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalRefundedAmount($value) {
		$this->total_refunded_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalTaxAmount($value) {
		$this->total_tax_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalTaxAmountActual($value) {
		$this->total_tax_amount_actual = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalShippingAmount($value) {
		$this->total_shipping_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalShippingAmountActual($value) {
		$this->total_shipping_amount_actual = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalDiscountAmount($value) {
		$this->total_discount_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalDiscountAmountActual($value) {
		$this->total_discount_amount_actual = $value;
		return $this;
	}



}