<?php

namespace App\Models\Traits;

use Illuminate\Support\Facades\Redis;

trait Cacheable {

    /**
     * Gets and/or sets a Redis key/value. Stores a serialized version, and unserializes the retrieved value. When a
     * setter function is passed (as an anonymous function), the key will be set to the serialized result of the
     * function, BUT ONLY if isn't already set.
     *
     * @param string $key               Redis key
     * @param callable $setterFunction  Anonymous function used to retrieve (and set) the value if it's not in the
     *                                  cache. This function should return whatever object you want to store,
     *                                  but it should NOT serialize it in any way
     * @return mixed|null|string
     */
    public static function getFromCacheOrSet($key, callable $setterFunction = null){
        $cachedValue = Redis::get($key);

        if($cachedValue){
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
                Redis::set($key, $serializedValue);
            }

            return $value;
        }
    }

}