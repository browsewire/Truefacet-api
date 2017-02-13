<?php

namespace App\Models\TradeIns;

use App;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ItemRequestedAtTf
 *
 * @property int product_id
 * @property int owning_customer_id
 * @property int item_requested_id
 * @property int price
 * @property string payout_rule_name
 * @property string sku
 */
class ItemRequestedAtTf extends Model
{
    protected $table = 'item_requested_at_tf';

    protected $primaryKey = 'id';

	public $timestamps = false;

    protected $fillable = [
        'product_id',
        'owning_customer_id',
        'item_requested_id',
        'price',
        'payout_rule_name',
        'sku',
    ];

    /**
     * The attributes that should be visible in arrays (aka, when rendered as JSON)
     *
     * @var array
     */
    protected $visible = [
        'id',
        'product_id',
        'owning_customer_id',
        'price',
        'payout_rule_name',
        'sku',

        /* Dynamic Relationships */
        'customer',
    ];

    /**
     *
     */
    public function itemRequested()
    {
        return $this->belongsTo('App\Models\TradeIns\ItemRequested', 'id', 'item_requested_id');
    }

    /**
     *
     */
    public function customer(){
        return $this->hasOne('App\Models\CustomerEntity', 'entity_id', 'owning_customer_id');
    }

    /**
     * Converts 'box_sizers' to string value
     *
     * @return null|string
     */
    public function getBoxSizersAttribute(){
        $boxAndPaper = $this->attributes['box_sizers'];
        $translator = App::make('App\Services\MagentoTranslator');

        return $translator->attribOptionIdToValue('box_and_paper', $boxAndPaper);
    }

    /**
     * Converts 'brand_id' to string value
     *
     * @return null|string
     */
    public function getBrandIdAttribute(){
        $brandId = $this->attributes['brand_id'];
        $translator = App::make('App\Services\MagentoTranslator');

        return $translator->attribOptionIdToValue('manufacturer', $brandId);
    }

    /**
     * Converts 'model_id' to string value
     *
     * @return null|string
     */
    public function getModelIdAttribute(){
        $modelId = $this->attributes['model_id'];
        $translator = App::make('App\Services\MagentoTranslator');

        return $translator->attribOptionIdToValue('watch_type', $modelId);
    }
}