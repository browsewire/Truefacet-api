<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductLink
 */
class CatalogProductLink extends Model
{
    protected $table = 'catalog_product_link';

    protected $primaryKey = 'link_id';

	public $timestamps = false;

    protected $fillable = [
        'product_id',
        'linked_product_id',
        'link_type_id'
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
	public function getLinkedProductId() {
		return $this->linked_product_id;
	}

	/**
	 * @return mixed
	 */
	public function getLinkTypeId() {
		return $this->link_type_id;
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
	public function setLinkedProductId($value) {
		$this->linked_product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkTypeId($value) {
		$this->link_type_id = $value;
		return $this;
	}



}