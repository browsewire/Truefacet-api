<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreEmailTemplate
 */
class CoreEmailTemplate extends Model
{
    protected $table = 'core_email_template';

    protected $primaryKey = 'template_id';

	public $timestamps = true;

    protected $fillable = [
        'template_code',
        'template_text',
        'template_styles',
        'template_type',
        'template_subject',
        'template_sender_name',
        'template_sender_email',
        'added_at',
        'modified_at',
        'orig_template_code',
        'orig_template_variables'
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
	 * @return mixed
	 */
	public function getOrigTemplateCode() {
		return $this->orig_template_code;
	}

	/**
	 * @return mixed
	 */
	public function getOrigTemplateVariables() {
		return $this->orig_template_variables;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrigTemplateCode($value) {
		$this->orig_template_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrigTemplateVariables($value) {
		$this->orig_template_variables = $value;
		return $this;
	}



}