<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductLinkType
 */
class CatalogProductLinkType extends Model
{
    protected $table = 'catalog_product_link_type';

    protected $primaryKey = 'link_type_id';

	public $timestamps = false;

    protected $fillable = [
        'code'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCode() {
		return $this->code;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setCode($value) {
		$this->code = $value;
		return $this;
	}



}