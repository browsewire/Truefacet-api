<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ImagecleaningTrack
 */
class ImagecleaningTrack extends Model
{
    protected $table = 'imagecleaning_track';

    public $timestamps = false;

    protected $fillable = [
        'entity_id',
        'image_name',
        'status'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEntityId() {
		return $this->entity_id;
	}

	/**
	 * @return mixed
	 */
	public function getImageName() {
		return $this->image_name;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityId($value) {
		$this->entity_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setImageName($value) {
		$this->image_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}



}