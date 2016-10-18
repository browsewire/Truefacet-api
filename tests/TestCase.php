<?php

class TestCase extends Illuminate\Foundation\Testing\TestCase {
    /**
     * Determines whether to run DB migrations during setUp and (migrate:reset) during tearDown. This helps speed up
     * unit tests a bit
     *
     * @var bool
     */
    protected $usesDb = true;

	/**
	 * Creates the application.
	 *
	 * @return \Illuminate\Foundation\Application
	 */
	public function createApplication()
	{
		$app = require __DIR__.'/../bootstrap/app.php';

		$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

		return $app;
	}

    public function setUp()
    {
        parent::setUp();
        // Clear out Redis cache before each test. Note that this
        Artisan::call('cache:clear');
    }

    public function tearDown()
    {
        parent::tearDown();
    }

}
