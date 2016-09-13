<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayListingAutoCategory
 */
class M2eproEbayListingAutoCategory extends Model
{
    protected $table = 'm2epro_ebay_listing_auto_category';

    public $timestamps = false;

    protected $fillable = [
        'listing_id',
        'group_id',
        'category_id',
        'adding_mode',
        'adding_template_category_id',
        'adding_template_other_category_id',
        'deleting_mode',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getListingId() {
		return $this->listing_id;
	}

	/**
	 * @return mixed
	 */
	public function getGroupId() {
		return $this->group_id;
	}

	/**
	 * @return mixed
	 */
	public function getCategoryId() {
		return $this->category_id;
	}

	/**
	 * @return mixed
	 */
	public function getAddingMode() {
		return $this->adding_mode;
	}

	/**
	 * @return mixed
	 */
	public function getAddingTemplateCategoryId() {
		return $this->adding_template_category_id;
	}

	/**
	 * @return mixed
	 */
	public function getAddingTemplateOtherCategoryId() {
		return $this->adding_template_other_category_id;
	}

	/**
	 * @return mixed
	 */
	public function getDeletingMode() {
		return $this->deleting_mode;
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
	public function setListingId($value) {
		$this->listing_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGroupId($value) {
		$this->group_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCategoryId($value) {
		$this->category_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAddingMode($value) {
		$this->adding_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAddingTemplateCategoryId($value) {
		$this->adding_template_category_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAddingTemplateOtherCategoryId($value) {
		$this->adding_template_other_category_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDeletingMode($value) {
		$this->deleting_mode = $value;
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