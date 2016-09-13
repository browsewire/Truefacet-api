<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductRelation
 */
class CatalogProductRelation extends Model
{
    protected $table = 'catalog_product_relation';

    public $timestamps = false;

    protected $fillable = [
        'parent_id',
        'child_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getParentId() {
		return $this->parent_id;
	}

	/**
	 * @return mixed
	 */
	public function getChildId() {
		return $this->child_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setParentId($value) {
		$this->parent_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setChildId($value) {
		$this->child_id = $value;
		return $this;
	}



}