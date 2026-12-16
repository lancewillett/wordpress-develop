<?php
/**
 * Intentional failure and passing controls for the fork's JUnit upload experiment.
 */
class Tests_Junit_Upload_Proof extends WP_UnitTestCase {
	public function test_main_suite_fails() {
		self::fail( 'Intentional failure to exercise the JUnit upload path.' );
	}

	/**
	 * @group ajax
	 */
	public function test_ajax_suite_runs() {
		$this->assertTrue( has_action( 'init' ) );
	}

	/**
	 * @group external-http
	 */
	public function test_external_http_suite_runs() {
		$this->assertTrue( has_action( 'init' ) );
	}
}
