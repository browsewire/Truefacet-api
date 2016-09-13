<?php

use App\Models\CoreConfigData;
use App\Models\Tag;

class TagControllerTest extends TestCase {

	/**
	 *
     * @group tag
	 */
	public function testShow()
	{
        /** @var CoreConfigData $configData */
        $configData = CoreConfigData::where('path','catalog/search/elasticsearch_servers')->first();
        $configData = $configData->getValue();
        print_r($configData);

        /** @var Tag $tag */
		$tag = Tag::find(1);

        print_r($tag->getName());
	}

}
