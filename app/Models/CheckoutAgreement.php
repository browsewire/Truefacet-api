<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CheckoutAgreement
 */
class CheckoutAgreement extends Model
{
    protected $table = 'checkout_agreement';

    protected $primaryKey = 'agreement_id';

	public $timestamps = false;

    protected $fillable = [
        'name',
        'content',
        'content_height',
        'checkbox_text',
        'is_active',
        'is_html'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getName() {
		return $this->name;
	}

	/**
	 * @return mixed
	 */
	public function getContent() {
		return $this->content;
	}

	/**
	 * @return mixed
	 */
	public function getContentHeight() {
		return $this->content_height;
	}

	/**
	 * @return mixed
	 */
	public function getCheckboxText() {
		return $this->checkbox_text;
	}

	/**
	 * @return mixed
	 */
	public function getIsActive() {
		return $this->is_active;
	}

	/**
	 * @return mixed
	 */
	public function getIsHtml() {
		return $this->is_html;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setName($value) {
		$this->name = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setContentHeight($value) {
		$this->content_height = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCheckboxText($value) {
		$this->checkbox_text = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsActive($value) {
		$this->is_active = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsHtml($value) {
		$this->is_html = $value;
		return $this;
	}



}