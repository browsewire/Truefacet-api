<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayTemplatePayment
 */
class M2eproEbayTemplatePayment extends Model
{
    protected $table = 'm2epro_ebay_template_payment';

    public $timestamps = false;

    protected $fillable = [
        'marketplace_id',
        'title',
        'is_custom_template',
        'pay_pal_mode',
        'pay_pal_email_address',
        'pay_pal_immediate_payment',
        'update_date',
        'create_date'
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
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @return mixed
	 */
	public function getIsCustomTemplate() {
		return $this->is_custom_template;
	}

	/**
	 * @return mixed
	 */
	public function getPayPalMode() {
		return $this->pay_pal_mode;
	}

	/**
	 * @return mixed
	 */
	public function getPayPalEmailAddress() {
		return $this->pay_pal_email_address;
	}

	/**
	 * @return mixed
	 */
	public function getPayPalImmediatePayment() {
		return $this->pay_pal_immediate_payment;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateDate() {
		return $this->update_date;
	}

	/**
	 * @return mixed
	 */
	public function getCreateDate() {
		return $this->create_date;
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
	public function setTitle($value) {
		$this->title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsCustomTemplate($value) {
		$this->is_custom_template = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPayPalMode($value) {
		$this->pay_pal_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPayPalEmailAddress($value) {
		$this->pay_pal_email_address = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPayPalImmediatePayment($value) {
		$this->pay_pal_immediate_payment = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateDate($value) {
		$this->update_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreateDate($value) {
		$this->create_date = $value;
		return $this;
	}



}