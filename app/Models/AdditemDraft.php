<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AdditemDraft
 */
class AdditemDraft extends Model
{
    protected $table = 'additem_draft';

    protected $primaryKey = 'additemdraft_id';

	public $timestamps = true;

    protected $fillable = [
        'vendor_id',
        'content'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getVendorId() {
		return $this->vendor_id;
	}

	/**
	 * @return mixed
	 */
	public function getContent() {
		return $this->content;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setVendorId($value) {
		$this->vendor_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setContent($value) {
		$this->content = $value;
		return $this;
	}



}