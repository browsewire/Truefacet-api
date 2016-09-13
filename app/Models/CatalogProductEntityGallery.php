<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductEntityGallery
 */
class CatalogProductEntityGallery extends Model
{
    protected $table = 'catalog_product_entity_gallery';

    protected $primaryKey = 'value_id';

	public $timestamps = false;

    protected $fillable = [
        'entity_type_id',
        'attribute_id',
        'store_id',
        'entity_id',
        'position',
        'value'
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
	public function getAttributeId() {
		return $this->attribute_id;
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
	public function getEntityId() {
		return $this->entity_id;
	}

	/**
	 * @return mixed
	 */
	public function getPosition() {
		return $this->position;
	}

	/**
	 * @return mixed
	 */
	public function getValue() {
		return $this->value;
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
	public function setAttributeId($value) {
		$this->attribute_id = $value;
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
	public function setEntityId($value) {
		$this->entity_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPosition($value) {
		$this->position = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValue($value) {
		$this->value = $value;
		return $this;
	}



}