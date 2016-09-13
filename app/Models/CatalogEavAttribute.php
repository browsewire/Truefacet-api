<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogEavAttribute
 */
class CatalogEavAttribute extends Model
{
    protected $table = 'catalog_eav_attribute';

    protected $primaryKey = 'attribute_id';

	public $timestamps = false;

    protected $fillable = [
        'frontend_input_renderer',
        'is_global',
        'is_visible',
        'is_searchable',
        'search_weight',
        'is_filterable',
        'is_comparable',
        'is_visible_on_front',
        'is_html_allowed_on_front',
        'is_used_for_price_rules',
        'is_filterable_in_search',
        'used_in_product_listing',
        'used_for_sort_by',
        'is_configurable',
        'apply_to',
        'is_visible_in_advanced_search',
        'position',
        'is_wysiwyg_enabled',
        'is_used_for_promo_rules',
        'is_used_in_autocomplete',
        'is_snowball_used',
        'is_fuzziness_enabled',
        'fuzziness_value',
        'fuzziness_prefix_length'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getFrontendInputRenderer() {
		return $this->frontend_input_renderer;
	}

	/**
	 * @return mixed
	 */
	public function getIsGlobal() {
		return $this->is_global;
	}

	/**
	 * @return mixed
	 */
	public function getIsVisible() {
		return $this->is_visible;
	}

	/**
	 * @return mixed
	 */
	public function getIsSearchable() {
		return $this->is_searchable;
	}

	/**
	 * @return mixed
	 */
	public function getSearchWeight() {
		return $this->search_weight;
	}

	/**
	 * @return mixed
	 */
	public function getIsFilterable() {
		return $this->is_filterable;
	}

	/**
	 * @return mixed
	 */
	public function getIsComparable() {
		return $this->is_comparable;
	}

	/**
	 * @return mixed
	 */
	public function getIsVisibleOnFront() {
		return $this->is_visible_on_front;
	}

	/**
	 * @return mixed
	 */
	public function getIsHtmlAllowedOnFront() {
		return $this->is_html_allowed_on_front;
	}

	/**
	 * @return mixed
	 */
	public function getIsUsedForPriceRules() {
		return $this->is_used_for_price_rules;
	}

	/**
	 * @return mixed
	 */
	public function getIsFilterableInSearch() {
		return $this->is_filterable_in_search;
	}

	/**
	 * @return mixed
	 */
	public function getUsedInProductListing() {
		return $this->used_in_product_listing;
	}

	/**
	 * @return mixed
	 */
	public function getUsedForSortBy() {
		return $this->used_for_sort_by;
	}

	/**
	 * @return mixed
	 */
	public function getIsConfigurable() {
		return $this->is_configurable;
	}

	/**
	 * @return mixed
	 */
	public function getApplyTo() {
		return $this->apply_to;
	}

	/**
	 * @return mixed
	 */
	public function getIsVisibleInAdvancedSearch() {
		return $this->is_visible_in_advanced_search;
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
	public function getIsWysiwygEnabled() {
		return $this->is_wysiwyg_enabled;
	}

	/**
	 * @return mixed
	 */
	public function getIsUsedForPromoRules() {
		return $this->is_used_for_promo_rules;
	}

	/**
	 * @return mixed
	 */
	public function getIsUsedInAutocomplete() {
		return $this->is_used_in_autocomplete;
	}

	/**
	 * @return mixed
	 */
	public function getIsSnowballUsed() {
		return $this->is_snowball_used;
	}

	/**
	 * @return mixed
	 */
	public function getIsFuzzinessEnabled() {
		return $this->is_fuzziness_enabled;
	}

	/**
	 * @return mixed
	 */
	public function getFuzzinessValue() {
		return $this->fuzziness_value;
	}

	/**
	 * @return mixed
	 */
	public function getFuzzinessPrefixLength() {
		return $this->fuzziness_prefix_length;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setFrontendInputRenderer($value) {
		$this->frontend_input_renderer = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsGlobal($value) {
		$this->is_global = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsVisible($value) {
		$this->is_visible = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsSearchable($value) {
		$this->is_searchable = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSearchWeight($value) {
		$this->search_weight = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsFilterable($value) {
		$this->is_filterable = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsComparable($value) {
		$this->is_comparable = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsVisibleOnFront($value) {
		$this->is_visible_on_front = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsHtmlAllowedOnFront($value) {
		$this->is_html_allowed_on_front = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsUsedForPriceRules($value) {
		$this->is_used_for_price_rules = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsFilterableInSearch($value) {
		$this->is_filterable_in_search = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUsedInProductListing($value) {
		$this->used_in_product_listing = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUsedForSortBy($value) {
		$this->used_for_sort_by = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsConfigurable($value) {
		$this->is_configurable = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setApplyTo($value) {
		$this->apply_to = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsVisibleInAdvancedSearch($value) {
		$this->is_visible_in_advanced_search = $value;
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
	public function setIsWysiwygEnabled($value) {
		$this->is_wysiwyg_enabled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsUsedForPromoRules($value) {
		$this->is_used_for_promo_rules = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsUsedInAutocomplete($value) {
		$this->is_used_in_autocomplete = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsSnowballUsed($value) {
		$this->is_snowball_used = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsFuzzinessEnabled($value) {
		$this->is_fuzziness_enabled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFuzzinessValue($value) {
		$this->fuzziness_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFuzzinessPrefixLength($value) {
		$this->fuzziness_prefix_length = $value;
		return $this;
	}



}