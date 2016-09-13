<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayTemplatePolicy
 */
class M2eproEbayTemplatePolicy extends Model
{
    protected $table = 'm2epro_ebay_template_policy';

    public $timestamps = false;

    protected $fillable = [
        'api_name',
        'api_identifier'
    ];

    protected $guarded = [];

    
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



}