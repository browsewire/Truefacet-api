<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class XmlconnectImages
 */
class XmlconnectImages extends Model
{
    protected $table = 'xmlconnect_images';

    protected $primaryKey = 'image_id';

	public $timestamps = false;

    protected $fillable = [
        'application_id',
        'image_file',
        'image_type',
        'order'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getApplicationId() {
		return $this->application_id;
	}

	/**
	 * @return mixed
	 */
	public function getImageFile() {
		return $this->image_file;
	}

	/**
	 * @return mixed
	 */
	public function getImageType() {
		return $this->image_type;
	}

	/**
	 * @return mixed
	 */
	public function getOrder() {
		return $this->order;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setApplicationId($value) {
		$this->application_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setImageFile($value) {
		$this->image_file = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setImageType($value) {
		$this->image_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrder($value) {
		$this->order = $value;
		return $this;
	}



}