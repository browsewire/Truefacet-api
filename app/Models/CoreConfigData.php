<?php

namespace App\Models;

use App\Models\Traits\Cacheable;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreConfigData
 *
 * Magento configuration values. Most are set via the admin panel
 *
 * @property string scope
 * @property int scope_id
 * @property string path
 * @property string value
 */
class CoreConfigData extends Model
{
    use Cacheable;

    /**
     * @var string $redisPrimaryKey First part of the redis storage key
     */
    public static $redisPrimaryKey = 'core_config_data';

    protected $table = 'core_config_data';

    protected $primaryKey = 'config_id';

	public $timestamps = false;

    protected $fillable = [
        'scope',
        'scope_id',
        'path',
        'value'
    ];

    protected $guarded = [];

    /**
     * Gets by path value. Assumed that path values are unique, as it only returns the first found result
     *
     * @param $path
     *
     * @return CoreConfigData
     */
    public static function getByPath($path){
        $redisKey = static::getRedisKey($path, 'path');

        /** @var CoreConfigData $coreConfigData */
        $coreConfigData = static::getFromCacheOrSet($redisKey, function() use ($path){
            return CoreConfigData::where('path', '=', $path)->first();
        });

        return $coreConfigData;
    }
}