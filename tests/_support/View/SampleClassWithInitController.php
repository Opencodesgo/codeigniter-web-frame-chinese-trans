<?php namespace Tests\Support\View;

/**
 * 测试，支持，视图，SampleClassWithInitController
 */

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class SampleClassWithInitController
 * 类SampleClassWithInitController。
 *
 * This class is only used to provide a reference point
 * during tests to make sure that things work as expected.
 * 本课程仅用于测试期间提供参考依据，以确保一切按预期运行。
 */

class SampleClassWithInitController
{
	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		$this->response = $response;
	}

	public function index()
	{
		return get_class($this->response);
	}
}
