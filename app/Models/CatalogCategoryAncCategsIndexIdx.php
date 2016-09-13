<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogCategoryAncCategsIndexIdx
 */
class CatalogCategoryAncCategsIndexIdx extends Model
{
    protected $table = 'catalog_category_anc_categs_index_idx';

    public $timestamps = false;

    protected $fillable = [
        'category_id',
        'path'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCategoryId() {
		return $this->category_id;
	}

	/**
	 * @return mixed
	 */
	public function getPath() {
		return $this->path;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategoryId($value) {
		$this->category_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPath($value) {
		$this->path = $value;
		return $this;
	}



}