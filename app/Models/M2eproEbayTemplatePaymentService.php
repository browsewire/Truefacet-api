<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayTemplatePaymentService
 */
class M2eproEbayTemplatePaymentService extends Model
{
    protected $table = 'm2epro_ebay_template_payment_service';

    public $timestamps = false;

    protected $fillable = [
        'template_payment_id',
        'code_name'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTemplatePaymentId() {
		return $this->template_payment_id;
	}

	/**
	 * @return mixed
	 */
	public function getCodeName() {
		return $this->code_name;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplatePaymentId($value) {
		$this->template_payment_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCodeName($value) {
		$this->code_name = $value;
		return $this;
	}



}