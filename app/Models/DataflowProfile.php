<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DataflowProfile
 */
class DataflowProfile extends Model
{
    protected $table = 'dataflow_profile';

    protected $primaryKey = 'profile_id';

	public $timestamps = true;

    protected $fillable = [
        'name',
        'actions_xml',
        'gui_data',
        'direction',
        'entity_type',
        'store_id',
        'data_transfer'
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
	public function getActionsXml() {
		return $this->actions_xml;
	}

	/**
	 * @return mixed
	 */
	public function getGuiData() {
		return $this->gui_data;
	}

	/**
	 * @return mixed
	 */
	public function getDirection() {
		return $this->direction;
	}

	/**
	 * @return mixed
	 */
	public function getEntityType() {
		return $this->entity_type;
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
	public function getDataTransfer() {
		return $this->data_transfer;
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
	public function setActionsXml($value) {
		$this->actions_xml = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGuiData($value) {
		$this->gui_data = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDirection($value) {
		$this->direction = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityType($value) {
		$this->entity_type = $value;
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
	public function setDataTransfer($value) {
		$this->data_transfer = $value;
		return $this;
	}



}