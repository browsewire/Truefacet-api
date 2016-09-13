<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavFormTypeEntity
 */
class EavFormTypeEntity extends Model
{
    protected $table = 'eav_form_type_entity';

    public $timestamps = false;

    protected $fillable = [
        'type_id',
        'entity_type_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTypeId() {
		return $this->type_id;
	}

	/**
	 * @return mixed
	 */
	public function getEntityTypeId() {
		return $this->entity_type_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTypeId($value) {
		$this->type_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityTypeId($value) {
		$this->entity_type_id = $value;
		return $this;
	}



}