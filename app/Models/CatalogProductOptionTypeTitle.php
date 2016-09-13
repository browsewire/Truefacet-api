<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductOptionTypeTitle
 */
class CatalogProductOptionTypeTitle extends Model
{
    protected $table = 'catalog_product_option_type_title';

    protected $primaryKey = 'option_type_title_id';

	public $timestamps = false;

    protected $fillable = [
        'option_type_id',
        'store_id',
        'title'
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
	public function getTitle() {
		return $this->title;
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
	public function setTitle($value) {
		$this->title = $value;
		return $this;
	}



}