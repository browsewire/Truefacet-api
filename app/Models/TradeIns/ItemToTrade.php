<?php

namespace App\Models\TradeIns;

use App;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ItemToTrade
 *
 * @property int $trade_request_id
 * @property string $item_type
 * @property int $brand_id
 * @property int $model_id
 * @property string $box_sizers
 * @property string $other_brands
 * @property string $item_name          Custom name/label we give the item. Used in emails, etc
 * @property string $tell_us
 * @property string $cost
 * @property string $list_price
 * @property string $retail_price
 * @property string $flip_price
 * @property string $destination
 * @property string $file_path
 * @property string $other_watch_type
 */
class ItemToTrade extends Model
{
    protected $table = 'item_to_trade';

    protected $primaryKey = 'id';

	public $timestamps = true;

    protected $fillable = [
        'id',
        'cost',
        'item_name',
        'list_price',
        'retail_price',
        'flip_price',
        'destination',
    ];

    /**
     * The attributes that should be visible in arrays (aka, when rendered as JSON)
     *
     * @var array
     */
    protected $visible = [
        'id',
        'item_type',
        'brand_id',
        'model_id',
        'box_sizers',
        'other_brands',
        'item_name',
        'tell_us',
        'cost',
        'list_price',
        'retail_price',
        'flip_price',
        'destination',
        'file_path',
        'other_watch_type',
    ];

    /**
     * Get the post that owns the comment.
     */
    public function tradeRequest()
    {
        return $this->belongsTo('App\Models\TradeIns\TradeInFinal', 'id', 'trade_in_final_id');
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