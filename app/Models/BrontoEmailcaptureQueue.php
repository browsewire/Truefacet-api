<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoEmailcaptureQueue
 */
class BrontoEmailcaptureQueue extends Model
{
    protected $table = 'bronto_emailcapture_queue';

    protected $primaryKey = 'queue_id';

	public $timestamps = true;

    protected $fillable = [
        'email_address'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEmailAddress() {
		return $this->email_address;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEmailAddress($value) {
		$this->email_address = $value;
		return $this;
	}



}