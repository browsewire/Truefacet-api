<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PaypalCert
 */
class PaypalCert extends Model
{
    protected $table = 'paypal_cert';

    protected $primaryKey = 'cert_id';

	public $timestamps = true;

    protected $fillable = [
        'website_id',
        'content'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getWebsiteId() {
		return $this->website_id;
	}

	/**
	 * @return mixed
	 */
	public function getContent() {
		return $this->content;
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
	public function setContent($value) {
		$this->content = $value;
		return $this;
	}



}