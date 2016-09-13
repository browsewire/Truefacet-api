<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductEntity
 */
class CatalogProductEntity extends Model
{
    protected $table = 'catalog_product_entity';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'entity_type_id',
        'attribute_set_id',
        'type_id',
        'sku',
        'has_options',
        'required_options'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEntityTypeId() {
		return $this->entity_type_id;
	}

	/**
	 * @return mixed
	 */
	public function getAttributeSetId() {
		return $this->attribute_set_id;
	}

	/**
	 * @return mixed
	 */
	public function getTypeId() {
		return $this->type_id;
	}

	/**
	 * @return mixed
	 */
	public function getSku() {
		return $this->sku;
	}

	/**
	 * @return mixed
	 */
	public function getHasOptions() {
		return $this->has_options;
	}

	/**
	 * @return mixed
	 */
	public function getRequiredOptions() {
		return $this->required_options;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityTypeId($value) {
		$this->entity_type_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAttributeSetId($value) {
		$this->attribute_set_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTypeId($value) {
		$this->type_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSku($value) {
		$this->sku = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHasOptions($value) {
		$this->has_options = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRequiredOptions($value) {
		$this->required_options = $value;
		return $this;
	}



}