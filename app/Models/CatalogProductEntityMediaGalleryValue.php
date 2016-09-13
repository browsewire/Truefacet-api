<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductEntityMediaGalleryValue
 */
class CatalogProductEntityMediaGalleryValue extends Model
{
    protected $table = 'catalog_product_entity_media_gallery_value';

    public $timestamps = false;

    protected $fillable = [
        'value_id',
        'store_id',
        'label',
        'position',
        'disabled'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getValueId() {
		return $this->value_id;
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
	public function getLabel() {
		return $this->label;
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
	public function getDisabled() {
		return $this->disabled;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setValueId($value) {
		$this->value_id = $value;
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
	public function setLabel($value) {
		$this->label = $value;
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
	public function setDisabled($value) {
		$this->disabled = $value;
		return $this;
	}



}