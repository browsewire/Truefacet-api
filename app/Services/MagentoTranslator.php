<?php namespace App\Services;

use App\Models\CoreConfigData;

/**
 * Class MagentoTranslator
 * TODO jordan prob don't need this
 *
 * @package App\Services
 */
class MagentoTranslator {

    /**
     * Returns the ElasticSearch index alias
     *
     * @return string|null
     */
    public function getStoreId(){
        $config = CoreConfigData::where('path', '=', 'catalog/search/elasticsearch_alias')->get();

        return count($config) ? $config[0] : null;
    }

    public function getCategoryId(){

    }

}
