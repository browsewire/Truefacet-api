<?php

use App\Models\CatalogProductEntity;
use App\Models\CoreConfigData;
use App\Models\Tag;

class TagControllerTest extends TestCase {

	/**
	 *
     * @group tag
	 */
	public function testShow()
	{

        $elasticSearchHost = null;
        $localConf = config('elasticsearch.connections.default.hosts'); // array
        if(!$localConf){
            // If no local config entered, get ti from the db
            /** @var CoreConfigData $configData */
            $elasticSearchHost = CoreConfigData::where('path','catalog/search/elasticsearch_servers')->first();
            $elasticSearchHost = $configData->getValue(); // "localhost:9200"
        }
        else{
            $elasticSearchHost = $localConf[0]; // default to first one
        }
        print_r($elasticSearchHost);

        CatalogProductEntity::find(1);

        $esQuery = [
                'query_string' => [
                    'query' => 'ring'
                ]
        ];

        $searchResults = Elasticsearch::index($esQuery);


        print_r($searchResults);

        /** @var Tag $tag */
		$tag = Tag::find(1);

//        print_r($tag->getName());
	}

}
