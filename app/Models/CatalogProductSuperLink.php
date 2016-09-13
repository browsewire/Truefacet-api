<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductSuperLink
 */
class CatalogProductSuperLink extends Model
{
    protected $table = 'catalog_product_super_link';

    protected $primaryKey = 'link_id';

	public $timestamps = false;

    protected $fillable = [
        'product_id',
        'parent_id'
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
	public function getParentId() {
		return $this->parent_id;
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
	public function setParentId($value) {
		$this->parent_id = $value;
		return $this;
	}



}