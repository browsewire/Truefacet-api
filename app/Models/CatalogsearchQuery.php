<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogsearchQuery
 */
class CatalogsearchQuery extends Model
{
    protected $table = 'catalogsearch_query';

    protected $primaryKey = 'query_id';

	public $timestamps = true;

    protected $fillable = [
        'query_text',
        'num_results',
        'popularity',
        'redirect',
        'synonym_for',
        'store_id',
        'display_in_terms',
        'is_active',
        'is_processed'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getQueryText() {
		return $this->query_text;
	}

	/**
	 * @return mixed
	 */
	public function getNumResults() {
		return $this->num_results;
	}

	/**
	 * @return mixed
	 */
	public function getPopularity() {
		return $this->popularity;
	}

	/**
	 * @return mixed
	 */
	public function getRedirect() {
		return $this->redirect;
	}

	/**
	 * @return mixed
	 */
	public function getSynonymFor() {
		return $this->synonym_for;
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
	public function getDisplayInTerms() {
		return $this->display_in_terms;
	}

	/**
	 * @return mixed
	 */
	public function getIsActive() {
		return $this->is_active;
	}

	/**
	 * @return mixed
	 */
	public function getIsProcessed() {
		return $this->is_processed;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setQueryText($value) {
		$this->query_text = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNumResults($value) {
		$this->num_results = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPopularity($value) {
		$this->popularity = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRedirect($value) {
		$this->redirect = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSynonymFor($value) {
		$this->synonym_for = $value;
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
	public function setDisplayInTerms($value) {
		$this->display_in_terms = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsActive($value) {
		$this->is_active = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsProcessed($value) {
		$this->is_processed = $value;
		return $this;
	}



}