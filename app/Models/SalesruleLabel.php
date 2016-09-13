<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesruleLabel
 */
class SalesruleLabel extends Model
{
    protected $table = 'salesrule_label';

    protected $primaryKey = 'label_id';

	public $timestamps = false;

    protected $fillable = [
        'rule_id',
        'store_id',
        'label'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getRuleId() {
		return $this->rule_id;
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
	public function getLabel() {
		return $this->label;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setRuleId($value) {
		$this->rule_id = $value;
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
	public function setLabel($value) {
		$this->label = $value;
		return $this;
	}



}