<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproAmazonDictionarySpecific
 */
class M2eproAmazonDictionarySpecific extends Model
{
    protected $table = 'm2epro_amazon_dictionary_specific';

    public $timestamps = false;

    protected $fillable = [
        'marketplace_id',
        'specific_id',
        'parent_specific_id',
        'xsd_hash',
        'title',
        'xml_tag',
        'xpath',
        'type',
        'values',
        'recommended_values',
        'params',
        'data_definition',
        'min_occurs',
        'max_occurs'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getMarketplaceId() {
		return $this->marketplace_id;
	}

	/**
	 * @return mixed
	 */
	public function getSpecificId() {
		return $this->specific_id;
	}

	/**
	 * @return mixed
	 */
	public function getParentSpecificId() {
		return $this->parent_specific_id;
	}

	/**
	 * @return mixed
	 */
	public function getXsdHash() {
		return $this->xsd_hash;
	}

	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @return mixed
	 */
	public function getXmlTag() {
		return $this->xml_tag;
	}

	/**
	 * @return mixed
	 */
	public function getXpath() {
		return $this->xpath;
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
	public function getValues() {
		return $this->values;
	}

	/**
	 * @return mixed
	 */
	public function getRecommendedValues() {
		return $this->recommended_values;
	}

	/**
	 * @return mixed
	 */
	public function getParams() {
		return $this->params;
	}

	/**
	 * @return mixed
	 */
	public function getDataDefinition() {
		return $this->data_definition;
	}

	/**
	 * @return mixed
	 */
	public function getMinOccurs() {
		return $this->min_occurs;
	}

	/**
	 * @return mixed
	 */
	public function getMaxOccurs() {
		return $this->max_occurs;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setMarketplaceId($value) {
		$this->marketplace_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSpecificId($value) {
		$this->specific_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setParentSpecificId($value) {
		$this->parent_specific_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setXsdHash($value) {
		$this->xsd_hash = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTitle($value) {
		$this->title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setXmlTag($value) {
		$this->xml_tag = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setXpath($value) {
		$this->xpath = $value;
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
	public function setValues($value) {
		$this->values = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRecommendedValues($value) {
		$this->recommended_values = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setParams($value) {
		$this->params = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDataDefinition($value) {
		$this->data_definition = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMinOccurs($value) {
		$this->min_occurs = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMaxOccurs($value) {
		$this->max_occurs = $value;
		return $this;
	}



}