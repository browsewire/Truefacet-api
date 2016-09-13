<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductBundleSelection
 */
class CatalogProductBundleSelection extends Model
{
    protected $table = 'catalog_product_bundle_selection';

    protected $primaryKey = 'selection_id';

	public $timestamps = false;

    protected $fillable = [
        'option_id',
        'parent_product_id',
        'product_id',
        'position',
        'is_default',
        'selection_price_type',
        'selection_price_value',
        'selection_qty',
        'selection_can_change_qty'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getOptionId() {
		return $this->option_id;
	}

	/**
	 * @return mixed
	 */
	public function getParentProductId() {
		return $this->parent_product_id;
	}

	/**
	 * @return mixed
	 */
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getPosition() {
		return $this->position;
	}

	/**
	 * @return mixed
	 */
	public function getIsDefault() {
		return $this->is_default;
	}

	/**
	 * @return mixed
	 */
	public function getSelectionPriceType() {
		return $this->selection_price_type;
	}

	/**
	 * @return mixed
	 */
	public function getSelectionPriceValue() {
		return $this->selection_price_value;
	}

	/**
	 * @return mixed
	 */
	public function getSelectionQty() {
		return $this->selection_qty;
	}

	/**
	 * @return mixed
	 */
	public function getSelectionCanChangeQty() {
		return $this->selection_can_change_qty;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setOptionId($value) {
		$this->option_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setParentProductId($value) {
		$this->parent_product_id = $value;
		return $this;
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
	public function setPosition($value) {
		$this->position = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsDefault($value) {
		$this->is_default = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSelectionPriceType($value) {
		$this->selection_price_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSelectionPriceValue($value) {
		$this->selection_price_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSelectionQty($value) {
		$this->selection_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSelectionCanChangeQty($value) {
		$this->selection_can_change_qty = $value;
		return $this;
	}



}