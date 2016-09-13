<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproAmazonMarketplace
 */
class M2eproAmazonMarketplace extends Model
{
    protected $table = 'm2epro_amazon_marketplace';

    protected $primaryKey = 'marketplace_id';

	public $timestamps = false;

    protected $fillable = [
        'developer_key',
        'default_currency'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getDeveloperKey() {
		return $this->developer_key;
	}

	/**
	 * @return mixed
	 */
	public function getDefaultCurrency() {
		return $this->default_currency;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setDeveloperKey($value) {
		$this->developer_key = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDefaultCurrency($value) {
		$this->default_currency = $value;
		return $this;
	}



}