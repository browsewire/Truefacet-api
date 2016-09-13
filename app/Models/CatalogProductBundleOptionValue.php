<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductBundleOptionValue
 */
class CatalogProductBundleOptionValue extends Model
{
    protected $table = 'catalog_product_bundle_option_value';

    protected $primaryKey = 'value_id';

	public $timestamps = false;

    protected $fillable = [
        'option_id',
        'store_id',
        'title'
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
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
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
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTitle($value) {
		$this->title = $value;
		return $this;
	}



}