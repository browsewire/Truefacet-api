<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class LogSummaryType
 */
class LogSummaryType extends Model
{
    protected $table = 'log_summary_type';

    protected $primaryKey = 'type_id';

	public $timestamps = false;

    protected $fillable = [
        'type_code',
        'period',
        'period_type'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTypeCode() {
		return $this->type_code;
	}

	/**
	 * @return mixed
	 */
	public function getPeriod() {
		return $this->period;
	}

	/**
	 * @return mixed
	 */
	public function getPeriodType() {
		return $this->period_type;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTypeCode($value) {
		$this->type_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPeriod($value) {
		$this->period = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPeriodType($value) {
		$this->period_type = $value;
		return $this;
	}



}