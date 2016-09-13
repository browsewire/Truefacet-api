<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproWizard
 */
class M2eproWizard extends Model
{
    protected $table = 'm2epro_wizard';

    public $timestamps = false;

    protected $fillable = [
        'nick',
        'view',
        'status',
        'step',
        'type',
        'priority'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getNick() {
		return $this->nick;
	}

	/**
	 * @return mixed
	 */
	public function getView() {
		return $this->view;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
	}

	/**
	 * @return mixed
	 */
	public function getStep() {
		return $this->step;
	}

	/**
	 * @return mixed
	 */
	public function getType() {
		return $this->type;
	}

	/**
	 * @return mixed
	 */
	public function getPriority() {
		return $this->priority;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setNick($value) {
		$this->nick = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setView($value) {
		$this->view = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStep($value) {
		$this->step = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setType($value) {
		$this->type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriority($value) {
		$this->priority = $value;
		return $this;
	}



}