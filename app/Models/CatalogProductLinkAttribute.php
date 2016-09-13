<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductLinkAttribute
 */
class CatalogProductLinkAttribute extends Model
{
    protected $table = 'catalog_product_link_attribute';

    protected $primaryKey = 'product_link_attribute_id';

	public $timestamps = false;

    protected $fillable = [
        'link_type_id',
        'product_link_attribute_code',
        'data_type'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getLinkTypeId() {
		return $this->link_type_id;
	}

	/**
	 * @return mixed
	 */
	public function getProductLinkAttributeCode() {
		return $this->product_link_attribute_code;
	}

	/**
	 * @return mixed
	 */
	public function getDataType() {
		return $this->data_type;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkTypeId($value) {
		$this->link_type_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductLinkAttributeCode($value) {
		$this->product_link_attribute_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDataType($value) {
		$this->data_type = $value;
		return $this;
	}



}