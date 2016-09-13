<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproAmazonTemplateSynchronization
 */
class M2eproAmazonTemplateSynchronization extends Model
{
    protected $table = 'm2epro_amazon_template_synchronization';

    protected $primaryKey = 'template_synchronization_id';

	public $timestamps = false;

    protected $fillable = [
        'list_mode',
        'list_status_enabled',
        'list_is_in_stock',
        'list_qty',
        'list_qty_value',
        'list_qty_value_max',
        'revise_update_qty',
        'revise_update_qty_max_applied_value_mode',
        'revise_update_qty_max_applied_value',
        'revise_update_price',
        'relist_mode',
        'relist_filter_user_lock',
        'relist_status_enabled',
        'relist_is_in_stock',
        'relist_qty',
        'relist_qty_value',
        'relist_qty_value_max',
        'stop_status_disabled',
        'stop_out_off_stock',
        'stop_qty',
        'stop_qty_value',
        'stop_qty_value_max'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getListMode() {
		return $this->list_mode;
	}

	/**
	 * @return mixed
	 */
	public function getListStatusEnabled() {
		return $this->list_status_enabled;
	}

	/**
	 * @return mixed
	 */
	public function getListIsInStock() {
		return $this->list_is_in_stock;
	}

	/**
	 * @return mixed
	 */
	public function getListQty() {
		return $this->list_qty;
	}

	/**
	 * @return mixed
	 */
	public function getListQtyValue() {
		return $this->list_qty_value;
	}

	/**
	 * @return mixed
	 */
	public function getListQtyValueMax() {
		return $this->list_qty_value_max;
	}

	/**
	 * @return mixed
	 */
	public function getReviseUpdateQty() {
		return $this->revise_update_qty;
	}

	/**
	 * @return mixed
	 */
	public function getReviseUpdateQtyMaxAppliedValueMode() {
		return $this->revise_update_qty_max_applied_value_mode;
	}

	/**
	 * @return mixed
	 */
	public function getReviseUpdateQtyMaxAppliedValue() {
		return $this->revise_update_qty_max_applied_value;
	}

	/**
	 * @return mixed
	 */
	public function getReviseUpdatePrice() {
		return $this->revise_update_price;
	}

	/**
	 * @return mixed
	 */
	public function getRelistMode() {
		return $this->relist_mode;
	}

	/**
	 * @return mixed
	 */
	public function getRelistFilterUserLock() {
		return $this->relist_filter_user_lock;
	}

	/**
	 * @return mixed
	 */
	public function getRelistStatusEnabled() {
		return $this->relist_status_enabled;
	}

	/**
	 * @return mixed
	 */
	public function getRelistIsInStock() {
		return $this->relist_is_in_stock;
	}

	/**
	 * @return mixed
	 */
	public function getRelistQty() {
		return $this->relist_qty;
	}

	/**
	 * @return mixed
	 */
	public function getRelistQtyValue() {
		return $this->relist_qty_value;
	}

	/**
	 * @return mixed
	 */
	public function getRelistQtyValueMax() {
		return $this->relist_qty_value_max;
	}

	/**
	 * @return mixed
	 */
	public function getStopStatusDisabled() {
		return $this->stop_status_disabled;
	}

	/**
	 * @return mixed
	 */
	public function getStopOutOffStock() {
		return $this->stop_out_off_stock;
	}

	/**
	 * @return mixed
	 */
	public function getStopQty() {
		return $this->stop_qty;
	}

	/**
	 * @return mixed
	 */
	public function getStopQtyValue() {
		return $this->stop_qty_value;
	}

	/**
	 * @return mixed
	 */
	public function getStopQtyValueMax() {
		return $this->stop_qty_value_max;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setListMode($value) {
		$this->list_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setListStatusEnabled($value) {
		$this->list_status_enabled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setListIsInStock($value) {
		$this->list_is_in_stock = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setListQty($value) {
		$this->list_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setListQtyValue($value) {
		$this->list_qty_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setListQtyValueMax($value) {
		$this->list_qty_value_max = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReviseUpdateQty($value) {
		$this->revise_update_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReviseUpdateQtyMaxAppliedValueMode($value) {
		$this->revise_update_qty_max_applied_value_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReviseUpdateQtyMaxAppliedValue($value) {
		$this->revise_update_qty_max_applied_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReviseUpdatePrice($value) {
		$this->revise_update_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRelistMode($value) {
		$this->relist_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRelistFilterUserLock($value) {
		$this->relist_filter_user_lock = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRelistStatusEnabled($value) {
		$this->relist_status_enabled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRelistIsInStock($value) {
		$this->relist_is_in_stock = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRelistQty($value) {
		$this->relist_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRelistQtyValue($value) {
		$this->relist_qty_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRelistQtyValueMax($value) {
		$this->relist_qty_value_max = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStopStatusDisabled($value) {
		$this->stop_status_disabled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStopOutOffStock($value) {
		$this->stop_out_off_stock = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStopQty($value) {
		$this->stop_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStopQtyValue($value) {
		$this->stop_qty_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStopQtyValueMax($value) {
		$this->stop_qty_value_max = $value;
		return $this;
	}



}