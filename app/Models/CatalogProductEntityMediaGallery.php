<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductEntityMediaGallery
 */
class CatalogProductEntityMediaGallery extends Model
{
    protected $table = 'catalog_product_entity_media_gallery';

    protected $primaryKey = 'value_id';

	public $timestamps = false;

    protected $fillable = [
        'attribute_id',
        'entity_id',
        'value'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAttributeId() {
		return $this->attribute_id;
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
	public function getValue() {
		return $this->value;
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
	public function setEntityId($value) {
		$this->entity_id = $value;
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