<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use League\Flysystem\Exception;

/**
 * Class MagentoEntity
 *
 * @property EavEntityType $entityType
 */
abstract class MagentoModel extends Model
{
    /**
     * @var string $entityTypeCode Type code that corresponds to the `entity_type_code` column in the
     * `eav_entity_type` table
     */
    protected static $entityTypeCode;

    /**
     * Returns EntityType model. Note, not static.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function entityType(){
        return $this->hasOne('App\Models\EavEntityType', 'entity_type_id', 'entity_type_id');
    }

    /**
     * Gets just the ID. Note that this static, unlike the Eloquent relationship function, `entityType()`. Child classes
     * should have $entityTypeCode set as a static property
     *
     * @return int|null
     * @throws Exception When $entityTypeCode property is not set in the child class
     */
    public static function getEntityTypeId(){
        if(!isset(static::$entityTypeCode)){
            throw new Exception(get_called_class() . ' should have $entityTypeCode set');
        }

        /** @var EavEntityType $entityType */
        $type = EavEntityType::where('entity_type_code', '=', static::$entityTypeCode)->first(['entity_type_id']);

        if($type){
            return $type->entity_type_id;
        }
        else{
            return null;
        }
    }

}