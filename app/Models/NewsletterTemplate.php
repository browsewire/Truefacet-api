<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NewsletterTemplate
 */
class NewsletterTemplate extends Model
{
    protected $table = 'newsletter_template';

    protected $primaryKey = 'template_id';

	public $timestamps = true;

    protected $fillable = [
        'template_code',
        'template_text',
        'template_text_preprocessed',
        'template_styles',
        'template_type',
        'template_subject',
        'template_sender_name',
        'template_sender_email',
        'template_actual',
        'added_at',
        'modified_at'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTemplateCode() {
		return $this->template_code;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateText() {
		return $this->template_text;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateTextPreprocessed() {
		return $this->template_text_preprocessed;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateStyles() {
		return $this->template_styles;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateType() {
		return $this->template_type;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateSubject() {
		return $this->template_subject;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateSenderName() {
		return $this->template_sender_name;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateSenderEmail() {
		return $this->template_sender_email;
	}

	/**
	 * @return mixed
	 */
	public function getTemplateActual() {
		return $this->template_actual;
	}

	/**
	 * @return mixed
	 */
	public function getAddedAt() {
		return $this->added_at;
	}

	/**
	 * @return mixed
	 */
	public function getModifiedAt() {
		return $this->modified_at;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateCode($value) {
		$this->template_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateText($value) {
		$this->template_text = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateTextPreprocessed($value) {
		$this->template_text_preprocessed = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateStyles($value) {
		$this->template_styles = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateType($value) {
		$this->template_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateSubject($value) {
		$this->template_subject = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateSenderName($value) {
		$this->template_sender_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateSenderEmail($value) {
		$this->template_sender_email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateActual($value) {
		$this->template_actual = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAddedAt($value) {
		$this->added_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setModifiedAt($value) {
		$this->modified_at = $value;
		return $this;
	}



}