<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoCommonApiSendQueue
 */
class BrontoCommonApiSendQueue extends Model
{
    protected $table = 'bronto_common_api_send_queue';

    protected $primaryKey = 'queue_id';

	public $timestamps = true;

    protected $fillable = [
        'store_id',
        'email_class',
        'email_data',
        'holding'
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
	public function getEmailClass() {
		return $this->email_class;
	}

	/**
	 * @return mixed
	 */
	public function getEmailData() {
		return $this->email_data;
	}

	/**
	 * @return mixed
	 */
	public function getHolding() {
		return $this->holding;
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
	public function setEmailClass($value) {
		$this->email_class = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEmailData($value) {
		$this->email_data = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHolding($value) {
		$this->holding = $value;
		return $this;
	}



}