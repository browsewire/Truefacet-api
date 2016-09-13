<?php

class TagControllerTest extends TestCase {

	/**
	 *
     * @group tag
	 */
	public function testShow()
	{
		$tag = \App\Models\Tag::find(1);

        print_r($tag->getName());
	}

}
