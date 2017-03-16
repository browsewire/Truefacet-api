<?php

namespace App\Models\TradeIns;

use App;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TradeStatus
 * -----------------
 * Status for a trade request. There are multiple statuses per trade request, and each one is tied to it via
 * $trade_request_id
 *
 * @property int $trade_request_id  ID of trade request that this status describes
 * @property int $status_type_id    ID of status type (contains the human-readable string)
 * @property string $status_date    Date this status took affect. Can be changed, unlike `created_at` or `updated_at`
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