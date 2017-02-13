<?php

namespace App\Models\TradeIns;

use App;
use DateTime;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TradeStatus
 *
 * @property int trade_request_id
 * @property int status_type_id
 * @property DateTime status_date
 */
class TradeStatus extends Model
{
    protected $table = 'trade_status';

    protected $primaryKey = 'id';

	public $timestamps = true;

    protected $fillable = [
        'trade_request_id',
        'status_type_id',
        'status_date',
    ];

    /**
     * The attributes that should be visible in arrays (aka, when rendered as JSON)
     *
     * @var array
     */
    protected $visible = [
        'id',
        'status_date',

        /* Dynamic */
        'tradeStatusType',
    ];

    public function tradeStatusType(){
        return $this->hasOne('App\Models\TradeIns\TradeStatusType', 'id', 'status_type_id');
    }

    public function tradeRequest(){
        return $this->belongsTo('App\Models\TradeIns\TradeRequest', 'id', 'trade_request_id');
    }

}