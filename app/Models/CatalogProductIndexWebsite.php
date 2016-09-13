<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogProductIndexWebsite
 */
class CatalogProductIndexWebsite extends Model
{
    protected $table = 'catalog_product_index_website';

    protected $primaryKey = 'website_id';

	public $timestamps = false;

    protected $fillable = [
        'website_date',
        'rate'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getWebsiteDate() {
		return $this->website_date;
	}

	/**
	 * @return mixed
	 */
	public function getRate() {
		return $this->rate;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setWebsiteDate($value) {
		$this->website_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRate($value) {
		$this->rate = $value;
		return $this;
	}



}