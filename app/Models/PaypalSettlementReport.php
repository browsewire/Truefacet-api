<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PaypalSettlementReport
 */
class PaypalSettlementReport extends Model
{
    protected $table = 'paypal_settlement_report';

    protected $primaryKey = 'report_id';

	public $timestamps = false;

    protected $fillable = [
        'report_date',
        'account_id',
        'filename',
        'last_modified'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getReportDate() {
		return $this->report_date;
	}

	/**
	 * @return mixed
	 */
	public function getAccountId() {
		return $this->account_id;
	}

	/**
	 * @return mixed
	 */
	public function getFilename() {
		return $this->filename;
	}

	/**
	 * @return mixed
	 */
	public function getLastModified() {
		return $this->last_modified;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setReportDate($value) {
		$this->report_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAccountId($value) {
		$this->account_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFilename($value) {
		$this->filename = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLastModified($value) {
		$this->last_modified = $value;
		return $this;
	}



}