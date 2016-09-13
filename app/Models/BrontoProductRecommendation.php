<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoProductRecommendation
 */
class BrontoProductRecommendation extends Model
{
    protected $table = 'bronto_product_recommendation';

    protected $primaryKey = 'entity_id';

	public $timestamps = false;

    protected $fillable = [
        'name',
        'content_type',
        'tag_id',
        'store_id',
        'tag_content',
        'number_of_items',
        'primary_source',
        'secondary_source',
        'fallback_source',
        'exclusion_source',
        'manual_primary_source',
        'manual_secondary_source',
        'manual_fallback_source',
        'manual_exclusion_source'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getName() {
		return $this->name;
	}

	/**
	 * @return mixed
	 */
	public function getContentType() {
		return $this->content_type;
	}

	/**
	 * @return mixed
	 */
	public function getTagId() {
		return $this->tag_id;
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
	public function getTagContent() {
		return $this->tag_content;
	}

	/**
	 * @return mixed
	 */
	public function getNumberOfItems() {
		return $this->number_of_items;
	}

	/**
	 * @return mixed
	 */
	public function getPrimarySource() {
		return $this->primary_source;
	}

	/**
	 * @return mixed
	 */
	public function getSecondarySource() {
		return $this->secondary_source;
	}

	/**
	 * @return mixed
	 */
	public function getFallbackSource() {
		return $this->fallback_source;
	}

	/**
	 * @return mixed
	 */
	public function getExclusionSource() {
		return $this->exclusion_source;
	}

	/**
	 * @return mixed
	 */
	public function getManualPrimarySource() {
		return $this->manual_primary_source;
	}

	/**
	 * @return mixed
	 */
	public function getManualSecondarySource() {
		return $this->manual_secondary_source;
	}

	/**
	 * @return mixed
	 */
	public function getManualFallbackSource() {
		return $this->manual_fallback_source;
	}

	/**
	 * @return mixed
	 */
	public function getManualExclusionSource() {
		return $this->manual_exclusion_source;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setName($value) {
		$this->name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setContentType($value) {
		$this->content_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTagId($value) {
		$this->tag_id = $value;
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
	public function setTagContent($value) {
		$this->tag_content = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNumberOfItems($value) {
		$this->number_of_items = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPrimarySource($value) {
		$this->primary_source = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSecondarySource($value) {
		$this->secondary_source = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFallbackSource($value) {
		$this->fallback_source = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExclusionSource($value) {
		$this->exclusion_source = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setManualPrimarySource($value) {
		$this->manual_primary_source = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setManualSecondarySource($value) {
		$this->manual_secondary_source = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setManualFallbackSource($value) {
		$this->manual_fallback_source = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setManualExclusionSource($value) {
		$this->manual_exclusion_source = $value;
		return $this;
	}



}