<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproListingLog
 */
class M2eproListingLog extends Model
{
    protected $table = 'm2epro_listing_log';

    public $timestamps = false;

    protected $fillable = [
        'listing_id',
        'product_id',
        'listing_product_id',
        'listing_title',
        'product_title',
        'action_id',
        'action',
        'initiator',
        'creator',
        'type',
        'priority',
        'description',
        'component_mode',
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
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getListingProductId() {
		return $this->listing_product_id;
	}

	/**
	 * @return mixed
	 */
	public function getListingTitle() {
		return $this->listing_title;
	}

	/**
	 * @return mixed
	 */
	public function getProductTitle() {
		return $this->product_title;
	}

	/**
	 * @return mixed
	 */
	public function getActionId() {
		return $this->action_id;
	}

	/**
	 * @return mixed
	 */
	public function getAction() {
		return $this->action;
	}

	/**
	 * @return mixed
	 */
	public function getInitiator() {
		return $this->initiator;
	}

	/**
	 * @return mixed
	 */
	public function getCreator() {
		return $this->creator;
	}

	/**
	 * @return mixed
	 */
	public function getType() {
		return $this->type;
	}

	/**
	 * @return mixed
	 */
	public function getPriority() {
		return $this->priority;
	}

	/**
	 * @return mixed
	 */
	public function getDescription() {
		return $this->description;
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
	public function setListingId($value) {
		$this->listing_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductId($value) {
		$this->product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setListingProductId($value) {
		$this->listing_product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setListingTitle($value) {
		$this->listing_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductTitle($value) {
		$this->product_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setActionId($value) {
		$this->action_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAction($value) {
		$this->action = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInitiator($value) {
		$this->initiator = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreator($value) {
		$this->creator = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setType($value) {
		$this->type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriority($value) {
		$this->priority = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDescription($value) {
		$this->description = $value;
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