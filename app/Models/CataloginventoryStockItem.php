<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CataloginventoryStockItem
 */
class CataloginventoryStockItem extends Model
{
    protected $table = 'cataloginventory_stock_item';

    protected $primaryKey = 'item_id';

	public $timestamps = false;

    protected $fillable = [
        'product_id',
        'stock_id',
        'qty',
        'min_qty',
        'use_config_min_qty',
        'is_qty_decimal',
        'backorders',
        'use_config_backorders',
        'min_sale_qty',
        'use_config_min_sale_qty',
        'max_sale_qty',
        'use_config_max_sale_qty',
        'is_in_stock',
        'low_stock_date',
        'notify_stock_qty',
        'use_config_notify_stock_qty',
        'manage_stock',
        'use_config_manage_stock',
        'stock_status_changed_auto',
        'use_config_qty_increments',
        'qty_increments',
        'use_config_enable_qty_inc',
        'enable_qty_increments',
        'is_decimal_divided'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getStockId() {
		return $this->stock_id;
	}

	/**
	 * @return mixed
	 */
	public function getQty() {
		return $this->qty;
	}

	/**
	 * @return mixed
	 */
	public function getMinQty() {
		return $this->min_qty;
	}

	/**
	 * @return mixed
	 */
	public function getUseConfigMinQty() {
		return $this->use_config_min_qty;
	}

	/**
	 * @return mixed
	 */
	public function getIsQtyDecimal() {
		return $this->is_qty_decimal;
	}

	/**
	 * @return mixed
	 */
	public function getBackorders() {
		return $this->backorders;
	}

	/**
	 * @return mixed
	 */
	public function getUseConfigBackorders() {
		return $this->use_config_backorders;
	}

	/**
	 * @return mixed
	 */
	public function getMinSaleQty() {
		return $this->min_sale_qty;
	}

	/**
	 * @return mixed
	 */
	public function getUseConfigMinSaleQty() {
		return $this->use_config_min_sale_qty;
	}

	/**
	 * @return mixed
	 */
	public function getMaxSaleQty() {
		return $this->max_sale_qty;
	}

	/**
	 * @return mixed
	 */
	public function getUseConfigMaxSaleQty() {
		return $this->use_config_max_sale_qty;
	}

	/**
	 * @return mixed
	 */
	public function getIsInStock() {
		return $this->is_in_stock;
	}

	/**
	 * @return mixed
	 */
	public function getLowStockDate() {
		return $this->low_stock_date;
	}

	/**
	 * @return mixed
	 */
	public function getNotifyStockQty() {
		return $this->notify_stock_qty;
	}

	/**
	 * @return mixed
	 */
	public function getUseConfigNotifyStockQty() {
		return $this->use_config_notify_stock_qty;
	}

	/**
	 * @return mixed
	 */
	public function getManageStock() {
		return $this->manage_stock;
	}

	/**
	 * @return mixed
	 */
	public function getUseConfigManageStock() {
		return $this->use_config_manage_stock;
	}

	/**
	 * @return mixed
	 */
	public function getStockStatusChangedAuto() {
		return $this->stock_status_changed_auto;
	}

	/**
	 * @return mixed
	 */
	public function getUseConfigQtyIncrements() {
		return $this->use_config_qty_increments;
	}

	/**
	 * @return mixed
	 */
	public function getQtyIncrements() {
		return $this->qty_increments;
	}

	/**
	 * @return mixed
	 */
	public function getUseConfigEnableQtyInc() {
		return $this->use_config_enable_qty_inc;
	}

	/**
	 * @return mixed
	 */
	public function getEnableQtyIncrements() {
		return $this->enable_qty_increments;
	}

	/**
	 * @return mixed
	 */
	public function getIsDecimalDivided() {
		return $this->is_decimal_divided;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductId($value) {
		$this->product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStockId($value) {
		$this->stock_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQty($value) {
		$this->qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMinQty($value) {
		$this->min_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUseConfigMinQty($value) {
		$this->use_config_min_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsQtyDecimal($value) {
		$this->is_qty_decimal = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBackorders($value) {
		$this->backorders = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUseConfigBackorders($value) {
		$this->use_config_backorders = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMinSaleQty($value) {
		$this->min_sale_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUseConfigMinSaleQty($value) {
		$this->use_config_min_sale_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMaxSaleQty($value) {
		$this->max_sale_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUseConfigMaxSaleQty($value) {
		$this->use_config_max_sale_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsInStock($value) {
		$this->is_in_stock = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLowStockDate($value) {
		$this->low_stock_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNotifyStockQty($value) {
		$this->notify_stock_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUseConfigNotifyStockQty($value) {
		$this->use_config_notify_stock_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setManageStock($value) {
		$this->manage_stock = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUseConfigManageStock($value) {
		$this->use_config_manage_stock = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStockStatusChangedAuto($value) {
		$this->stock_status_changed_auto = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUseConfigQtyIncrements($value) {
		$this->use_config_qty_increments = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyIncrements($value) {
		$this->qty_increments = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUseConfigEnableQtyInc($value) {
		$this->use_config_enable_qty_inc = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEnableQtyIncrements($value) {
		$this->enable_qty_increments = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsDecimalDivided($value) {
		$this->is_decimal_divided = $value;
		return $this;
	}



}