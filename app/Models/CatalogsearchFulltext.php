<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogsearchFulltext
 */
class CatalogsearchFulltext extends Model
{
    protected $table = 'catalogsearch_fulltext';

    protected $primaryKey = 'fulltext_id';

	public $timestamps = false;

    protected $fillable = [
        'product_id',
        'store_id',
        'data_index'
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
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getDataIndex() {
		return $this->data_index;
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
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDataIndex($value) {
		$this->data_index = $value;
		return $this;
	}



}