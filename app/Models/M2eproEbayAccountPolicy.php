<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayAccountPolicy
 */
class M2eproEbayAccountPolicy extends Model
{
    protected $table = 'm2epro_ebay_account_policy';

    public $timestamps = false;

    protected $fillable = [
        'account_id',
        'marketplace_id',
        'type',
        'api_name',
        'api_identifier',
        'api_info'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAccountId() {
		return $this->account_id;
	}

	/**
	 * @return mixed
	 */
	public function getMarketplaceId() {
		return $this->marketplace_id;
	}

	/**
	 * @return mixed
	 */
	public function getType() {
		return $this->type;
	}

	/**
	 * @return mixed
	 */
	public function getApiName() {
		return $this->api_name;
	}

	/**
	 * @return mixed
	 */
	public function getApiIdentifier() {
		return $this->api_identifier;
	}

	/**
	 * @return mixed
	 */
	public function getApiInfo() {
		return $this->api_info;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setAccountId($value) {
		$this->account_id = $value;
		return $this;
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
	public function setType($value) {
		$this->type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setApiName($value) {
		$this->api_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setApiIdentifier($value) {
		$this->api_identifier = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setApiInfo($value) {
		$this->api_info = $value;
		return $this;
	}



}