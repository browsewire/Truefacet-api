<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductBundleSelectionPrice
 */
class CatalogProductBundleSelectionPrice extends Model
{
    protected $table = 'catalog_product_bundle_selection_price';

    public $timestamps = false;

    protected $fillable = [
        'selection_id',
        'website_id',
        'selection_price_type',
        'selection_price_value'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getSelectionId() {
		return $this->selection_id;
	}

	/**
	 * @return mixed
	 */
	public function getWebsiteId() {
		return $this->website_id;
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
	 * @param $value
	 * @return $this
	 */
	public function setSelectionId($value) {
		$this->selection_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWebsiteId($value) {
		$this->website_id = $value;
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



}