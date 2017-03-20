<?php namespace App\Services\Magento;

use App\Models\EavAttribute;

/**
 * Class MagentoLookupService
 * --------------------------
 * Provides generalized translation (e.g., EAV ID -> value) and basic lookup services (e.g., looking up default values)
 * for Magento
 *
 *
 * @package App\Services\Magento
 */
class MagentoLookupService {
    const STORE_ID_ADMIN = 0;
    const STORE_ID_MAIN = 1;

    /**
     * Converts a Magento EAV attribute code (an ID) to its string value
     *
     * @param string $attribCode        The attribute code (e.g., 'manufacturer', 'color', 'gender')
     * @param int|string $optionId      The ID of the option (e.g., the _type_ of manufacturer, like 'Armani')
     *
     * @return null|string
     */
    public function getAttribValueFromId($attribCode, $optionId){
        $attribValue = null;

        if(!is_null($optionId)){
            $manufacturerMap = EavAttribute::buildAttributeValuesMap($attribCode, $this->getStoreIds());
            $manufacturerMap = array_flip($manufacturerMap);
            if(isset($manufacturerMap[$optionId])){
                $attribValue = $manufacturerMap[$optionId];
            }
        }

        return $attribValue;
    }

    /**
     * Array of store ids to make queries on. These are used to filter:
     *  1. Filter search results
     *  2. Filter attribute option values, when creating code=>id maps
     *
     * @param bool $idsToString Whether to cast the storeIds to strings or keep them as ints. Default: true
     *
     * @return array
     *
     * @see EavAttribute::getByCode()
     * @see MagentoTranslator::setCommonFilters()
     *
     * TODO make this a very long-lived, cached lookup?
     */
    public function getStoreIds($idsToString = true){

        return $idsToString ?
            [(string) self::STORE_ID_ADMIN, (string) self::STORE_ID_MAIN] :
            [self::STORE_ID_ADMIN, self::STORE_ID_MAIN];
    }
}