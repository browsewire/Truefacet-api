<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TaxClass
 */
class TaxClass extends Model
{
    protected $table = 'tax_class';

    protected $primaryKey = 'class_id';

	public $timestamps = false;

    protected $fillable = [
        'class_name',
        'op_avatax_code',
        'class_type'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getClassName() {
		return $this->class_name;
	}

	/**
	 * @return mixed
	 */
	public function getOpAvataxCode() {
		return $this->op_avatax_code;
	}

	/**
	 * @return mixed
	 */
	public function getClassType() {
		return $this->class_type;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setClassName($value) {
		$this->class_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOpAvataxCode($value) {
		$this->op_avatax_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setClassType($value) {
		$this->class_type = $value;
		return $this;
	}



}