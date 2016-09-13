<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayTemplateReturn
 */
class M2eproEbayTemplateReturn extends Model
{
    protected $table = 'm2epro_ebay_template_return';

    public $timestamps = false;

    protected $fillable = [
        'marketplace_id',
        'title',
        'is_custom_template',
        'accepted',
        'option',
        'within',
        'shipping_cost',
        'restocking_fee',
        'description',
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
	public function getAccepted() {
		return $this->accepted;
	}

	/**
	 * @return mixed
	 */
	public function getOption() {
		return $this->option;
	}

	/**
	 * @return mixed
	 */
	public function getWithin() {
		return $this->within;
	}

	/**
	 * @return mixed
	 */
	public function getShippingCost() {
		return $this->shipping_cost;
	}

	/**
	 * @return mixed
	 */
	public function getRestockingFee() {
		return $this->restocking_fee;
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
	public function setAccepted($value) {
		$this->accepted = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOption($value) {
		$this->option = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWithin($value) {
		$this->within = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingCost($value) {
		$this->shipping_cost = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRestockingFee($value) {
		$this->restocking_fee = $value;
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