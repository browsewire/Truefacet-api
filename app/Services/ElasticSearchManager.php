<?php namespace App\Services;

use App\Models\CoreConfigData;

class ElasticSearchManager {

    /**
     * Returns the ElasticSearch index alias
     *
     * @return string|null
     */
    public function getIndexAlias(){
        $config = CoreConfigData::where('path', '=', 'catalog/search/elasticsearch_alias')->get();

        return count($config) ? $config[0] : null;
    }

    /**
     * Returns server that ElasticSearch is on, e.g. = "localhost:9200"
     *
     * @return string|null
     */
    public function getServer(){
        $config = CoreConfigData::where('path', '=', 'catalog/search/elasticsearch_servers')->get();

        return count($config) ? $config[0] : null;
    }

}
