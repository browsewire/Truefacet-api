<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogCategoryProductIndexEnblIdx
 */
class CatalogCategoryProductIndexEnblIdx extends Model
{
    protected $table = 'catalog_category_product_index_enbl_idx';

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'visibility'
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
	public function getVisibility() {
		return $this->visibility;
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
	public function setVisibility($value) {
		$this->visibility = $value;
		return $this;
	}



}