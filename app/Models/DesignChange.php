<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DesignChange
 */
class DesignChange extends Model
{
    protected $table = 'design_change';

    protected $primaryKey = 'design_change_id';

	public $timestamps = false;

    protected $fillable = [
        'store_id',
        'design',
        'date_from',
        'date_to'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getDesign() {
		return $this->design;
	}

	/**
	 * @return mixed
	 */
	public function getDateFrom() {
		return $this->date_from;
	}

	/**
	 * @return mixed
	 */
	public function getDateTo() {
		return $this->date_to;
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
	public function setDesign($value) {
		$this->design = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDateFrom($value) {
		$this->date_from = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDateTo($value) {
		$this->date_to = $value;
		return $this;
	}



}