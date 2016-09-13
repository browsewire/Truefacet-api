<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogsearchResult
 */
class CatalogsearchResult extends Model
{
    protected $table = 'catalogsearch_result';

    public $timestamps = false;

    protected $fillable = [
        'query_id',
        'product_id',
        'relevance'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getQueryId() {
		return $this->query_id;
	}

	/**
	 * @return mixed
	 */
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getRelevance() {
		return $this->relevance;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setQueryId($value) {
		$this->query_id = $value;
		return $this;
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
	public function setRelevance($value) {
		$this->relevance = $value;
		return $this;
	}



}