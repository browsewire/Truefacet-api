<?php

namespace App\Models\Traits;

use App\Models\ElasticSearch\Query;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\Process\Exception\LogicException;

trait Cacheable {
    /**
     * @var int Default expiration time for Redis keys, in seconds
     */
    public static $expirationTime = 86400; // 24 hours

    /**
     * Gets and/or sets a Redis key/value. Stores a serialized version, and unserializes the retrieved value. When a
     * setter function is passed (as an anonymous function), the key will be set to the serialized result of the
     * function, BUT ONLY if isn't already set.
     *
     * @param string $key               Redis key
     * @param callable $setterFunction  Anonymous function used to retrieve (and set) the value if it's not in the
     *                                  cache. This function should return whatever object you want to store,
     *                                  but it should NOT serialize it in any way
     * @param int $expirationTime       When the key should expire, in seconds. Default: 24 hours
     * @return mixed|null|string
     */
    public static function getFromCacheOrSet($key, callable $setterFunction = null, $expirationTime = null){
        if(!$expirationTime){
            $expirationTime = static::$expirationTime;
        }

        if($cachedValue = Redis::get($key)){
            $cachedValue = unserialize($cachedValue);
            return $cachedValue;
        }
        else{
            if(is_null($setterFunction)){
                return null;
            }

            $value = $setterFunction();

            // Only set if not null
            if(!is_null($value)){
                $serializedValue = serialize($value);
                Redis::setex($key, $expirationTime, $serializedValue);
            }

            return $value;
        }
    }

    /**
     * Standardizes Redis key creation. e.g., $primaryKey:$variablePiece:$other (colon-delimited)
     *
     * @param string $variablePiece     Normally a model's primary key value. But should be unique per table
     * @param string $other             Something like column name
     * @param string $primaryKey        Primary key or other for object being indexed. Sort of like a namespace.
     * @return string
     */
    public static function getRedisKey($variablePiece, $other, $primaryKey = null){
        if(is_null($primaryKey)){
            if(isset(static::$redisPrimaryKey)){
                $primaryKey = static::$redisPrimaryKey;
            }
            else{
                throw new LogicException('No primary key for Redis key creation found. Make sure it\'s set');
            }

        }
        return $primaryKey . ':' . $variablePiece . ':' . $other;
    }

}