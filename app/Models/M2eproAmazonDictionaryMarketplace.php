<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproAmazonDictionaryMarketplace
 */
class M2eproAmazonDictionaryMarketplace extends Model
{
    protected $table = 'm2epro_amazon_dictionary_marketplace';

    public $timestamps = false;

    protected $fillable = [
        'marketplace_id',
        'nodes'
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
	public function getNodes() {
		return $this->nodes;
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
	public function setNodes($value) {
		$this->nodes = $value;
		return $this;
	}



}