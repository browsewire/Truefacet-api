<?php

namespace App\Models\TradeIns;

use App;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ItemRequestedAtTf
 * ----------------------------------
 * Any TrueFacet info for the item a customer wants
 *
 * @property int $product_id            ID of Magento product entity this refers to
 * @property int $owning_customer_id    ID of Magento customer that owns/is-selling this product
 * @property int $item_requested_id     Refers back to the ItemRequested object
 * @property string $price (decimal)    The price of the item in our system
 * @property int $payout_rule_name      Payout rule for customer
 * @property string $sku                SKU of Magento product entity this refers to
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

        /** @var App\Services\Magento\MagentoLookupService $lookupService */
        $lookupService = App::make('App\Services\Magento\MagentoLookupService');

        return $lookupService->getAttribValueFromId('box_and_paper', $boxAndPaper);
    }

    /**
     * Converts 'brand_id' to string value
     *
     * @return null|string
     */
    public function getBrandIdAttribute(){
        $brandId = $this->attributes['brand_id'];

        /** @var App\Services\Magento\MagentoLookupService $lookupService */
        $lookupService = App::make('App\Services\Magento\MagentoLookupService');

        return $lookupService->getAttribValueFromId('manufacturer', $brandId);
    }

    /**
     * Converts 'model_id' to string value
     *
     * @return null|string
     */
    public function getModelIdAttribute(){
        $modelId = $this->attributes['model_id'];

        /** @var App\Services\Magento\MagentoLookupService $lookupService */
        $lookupService = App::make('App\Services\Magento\MagentoLookupService');

        return $lookupService->getAttribValueFromId('watch_type', $modelId);
    }
}