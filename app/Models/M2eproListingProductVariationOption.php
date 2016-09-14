<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproListingProductVariationOption
 */
class M2eproListingProductVariationOption extends Model
{
    protected $table = 'm2epro_listing_product_variation_option';

    public $timestamps = false;

    protected $fillable = [
        'listing_product_variation_id',
        'product_id',
        'product_type',
        'attribute',
        'option',
        'component_mode',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getListingProductVariationId() {
		return $this->listing_product_variation_id;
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
	public function getProductType() {
		return $this->product_type;
	}

	/**
	 * @return mixed
	 */
	public function getAttributeCol() {
		return $this->attribute;
	}

	/**
	 * @return mixed
	 */
	public function getOption() {
		return $this->option;
	}

	/**
	 * @return mixed
	 */
	public function getComponentMode() {
		return $this->component_mode;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateDate() {
		return $this->update_date;
	}

	/**
	 * @return mixed
	 */
	public function getCreateDate() {
		return $this->create_date;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setListingProductVariationId($value) {
		$this->listing_product_variation_id = $value;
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
	public function setProductType($value) {
		$this->product_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAttributeCol($value) {
		$this->attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOption($value) {
		$this->option = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setComponentMode($value) {
		$this->component_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateDate($value) {
		$this->update_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreateDate($value) {
		$this->create_date = $value;
		return $this;
	}



}