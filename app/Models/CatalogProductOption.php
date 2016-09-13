<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductOption
 */
class CatalogProductOption extends Model
{
    protected $table = 'catalog_product_option';

    protected $primaryKey = 'option_id';

	public $timestamps = false;

    protected $fillable = [
        'product_id',
        'type',
        'is_require',
        'sku',
        'max_characters',
        'file_extension',
        'image_size_x',
        'image_size_y',
        'sort_order'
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
	public function getType() {
		return $this->type;
	}

	/**
	 * @return mixed
	 */
	public function getIsRequire() {
		return $this->is_require;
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
	public function getMaxCharacters() {
		return $this->max_characters;
	}

	/**
	 * @return mixed
	 */
	public function getFileExtension() {
		return $this->file_extension;
	}

	/**
	 * @return mixed
	 */
	public function getImageSizeX() {
		return $this->image_size_x;
	}

	/**
	 * @return mixed
	 */
	public function getImageSizeY() {
		return $this->image_size_y;
	}

	/**
	 * @return mixed
	 */
	public function getSortOrder() {
		return $this->sort_order;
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
	public function setType($value) {
		$this->type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsRequire($value) {
		$this->is_require = $value;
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
	public function setMaxCharacters($value) {
		$this->max_characters = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFileExtension($value) {
		$this->file_extension = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setImageSizeX($value) {
		$this->image_size_x = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setImageSizeY($value) {
		$this->image_size_y = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSortOrder($value) {
		$this->sort_order = $value;
		return $this;
	}



}