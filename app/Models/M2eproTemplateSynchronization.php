<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproTemplateSynchronization
 */
class M2eproTemplateSynchronization extends Model
{
    protected $table = 'm2epro_template_synchronization';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'revise_change_listing',
        'revise_change_selling_format_template',
        'component_mode',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @return mixed
	 */
	public function getReviseChangeListing() {
		return $this->revise_change_listing;
	}

	/**
	 * @return mixed
	 */
	public function getReviseChangeSellingFormatTemplate() {
		return $this->revise_change_selling_format_template;
	}

	/**
	 * @return mixed
	 */
	public function getComponentMode() {
		return $this->component_mode;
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
	public function setTitle($value) {
		$this->title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReviseChangeListing($value) {
		$this->revise_change_listing = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReviseChangeSellingFormatTemplate($value) {
		$this->revise_change_selling_format_template = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setComponentMode($value) {
		$this->component_mode = $value;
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