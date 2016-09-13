<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductBundleStockIndex
 */
class CatalogProductBundleStockIndex extends Model
{
    protected $table = 'catalog_product_bundle_stock_index';

    public $timestamps = false;

    protected $fillable = [
        'entity_id',
        'website_id',
        'stock_id',
        'option_id',
        'stock_status'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEntityId() {
		return $this->entity_id;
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
	public function getStockId() {
		return $this->stock_id;
	}

	/**
	 * @return mixed
	 */
	public function getOptionId() {
		return $this->option_id;
	}

	/**
	 * @return mixed
	 */
	public function getStockStatus() {
		return $this->stock_status;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityId($value) {
		$this->entity_id = $value;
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
	public function setStockId($value) {
		$this->stock_id = $value;
		return $this;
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
	public function setStockStatus($value) {
		$this->stock_status = $value;
		return $this;
	}



}