<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoEmailTemplate
 */
class BrontoEmailTemplate extends Model
{
    protected $table = 'bronto_email_template';

    protected $primaryKey = 'core_template_id';

	public $timestamps = false;

    protected $fillable = [
        'template_send_type',
        'orig_template_text',
        'bronto_message_id',
        'bronto_message_name',
        'bronto_message_approved',
        'store_id',
        'sales_rule',
        'product_recommendation',
        'send_flags',
        'inline_css'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTemplateSendType() {
		return $this->template_send_type;
	}

	/**
	 * @return mixed
	 */
	public function getOrigTemplateText() {
		return $this->orig_template_text;
	}

	/**
	 * @return mixed
	 */
	public function getBrontoMessageId() {
		return $this->bronto_message_id;
	}

	/**
	 * @return mixed
	 */
	public function getBrontoMessageName() {
		return $this->bronto_message_name;
	}

	/**
	 * @return mixed
	 */
	public function getBrontoMessageApproved() {
		return $this->bronto_message_approved;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getSalesRule() {
		return $this->sales_rule;
	}

	/**
	 * @return mixed
	 */
	public function getProductRecommendation() {
		return $this->product_recommendation;
	}

	/**
	 * @return mixed
	 */
	public function getSendFlags() {
		return $this->send_flags;
	}

	/**
	 * @return mixed
	 */
	public function getInlineCss() {
		return $this->inline_css;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateSendType($value) {
		$this->template_send_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrigTemplateText($value) {
		$this->orig_template_text = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrontoMessageId($value) {
		$this->bronto_message_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrontoMessageName($value) {
		$this->bronto_message_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrontoMessageApproved($value) {
		$this->bronto_message_approved = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSalesRule($value) {
		$this->sales_rule = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductRecommendation($value) {
		$this->product_recommendation = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSendFlags($value) {
		$this->send_flags = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInlineCss($value) {
		$this->inline_css = $value;
		return $this;
	}



}