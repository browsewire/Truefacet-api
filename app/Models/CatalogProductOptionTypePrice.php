<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductOptionTypePrice
 */
class CatalogProductOptionTypePrice extends Model
{
    protected $table = 'catalog_product_option_type_price';

    protected $primaryKey = 'option_type_price_id';

	public $timestamps = false;

    protected $fillable = [
        'option_type_id',
        'store_id',
        'price',
        'price_type'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getOptionTypeId() {
		return $this->option_type_id;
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
	public function getPrice() {
		return $this->price;
	}

	/**
	 * @return mixed
	 */
	public function getPriceType() {
		return $this->price_type;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setOptionTypeId($value) {
		$this->option_type_id = $value;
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
	public function setPrice($value) {
		$this->price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceType($value) {
		$this->price_type = $value;
		return $this;
	}



}