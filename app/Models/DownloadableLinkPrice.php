<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DownloadableLinkPrice
 */
class DownloadableLinkPrice extends Model
{
    protected $table = 'downloadable_link_price';

    protected $primaryKey = 'price_id';

	public $timestamps = false;

    protected $fillable = [
        'link_id',
        'website_id',
        'price'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getLinkId() {
		return $this->link_id;
	}

	/**
	 * @return mixed
	 */
	public function getWebsiteId() {
		return $this->website_id;
	}

	/**
	 * @return mixed
	 */
	public function getPrice() {
		return $this->price;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setLinkId($value) {
		$this->link_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWebsiteId($value) {
		$this->website_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPrice($value) {
		$this->price = $value;
		return $this;
	}



}