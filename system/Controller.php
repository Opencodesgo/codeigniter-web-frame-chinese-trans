<?php
/**
 * CodeIgniter，控制器
 */

/**
 * This file is part of the CodeIgniter 4 framework.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace CodeIgniter;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Validation\Exceptions\ValidationException;
use CodeIgniter\Validation\Validation;
use Config\Services;
use Psr\Log\LoggerInterface;

/**
 * Class Controller
 * 控制器类。
 */
class Controller
{
	/**
	 * Helpers that will be automatically loaded on class instantiation.
	 * 将在类实例化时自动加载的帮助程序
	 *
	 * @var array
	 */
	protected $helpers = [];

	/**
	 * Instance of the main Request object.
	 * 主请求对象的实例
	 *
	 * @var RequestInterface
	 */
	protected $request;

	/**
	 * Instance of the main response object.
	 * 主响应对象的实例
	 *
	 * @var ResponseInterface
	 */
	protected $response;

	/**
	 * Instance of logger to use.
	 * 要使用的记录器实例
	 *
	 * @var LoggerInterface
	 */
	protected $logger;

	/**
	 * Should enforce HTTPS access for all methods in this controller.
	 * 应该对该控制器中的所有方法强制HTTPS访问
	 *
	 * @var integer Number of seconds to set HSTS header
	 */
	protected $forceHTTPS = 0;

	/**
	 * Once validation has been run, will hold the Validation instance.
	 * 运行验证后，将保存validation实例。
	 *
	 * @var Validation
	 */
	protected $validator;

	//--------------------------------------------------------------------

	/**
	 * Constructor.
	 * 构造函数
	 *
	 * @param RequestInterface  $request
	 * @param ResponseInterface $response
	 * @param LoggerInterface   $logger
	 *
	 * @throws HTTPException
	 */
	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		$this->request  = $request;
		$this->response = $response;
		$this->logger   = $logger;

		if ($this->forceHTTPS > 0)
		{
			$this->forceHTTPS($this->forceHTTPS);
		}

		// Autoload helper files.
		// 自动加载帮助文件
		helper($this->helpers);
	}

	//--------------------------------------------------------------------

	/**
	 * A convenience method to use when you need to ensure that a single
	 * method is reached only via HTTPS. If it isn't, then a redirect
	 * will happen back to this method and HSTS header will be sent
	 * to have modern browsers transform requests automatically.
	 * 当需要确保单个方法仅通过 HTTPS 访问时，可使用此便捷方法。
	 * 若未通过 HTTPS 访问，则会重定向回该方法，并发送 HSTS 头部，以便现代浏览器自动转换请求。
	 *
	 * @param integer $duration The number of seconds this link should be
	 *                          considered secure for. Only with HSTS header.
	 *                          Default value is 1 year.
	 *
	 * @throws HTTPException
	 */
	protected function forceHTTPS(int $duration = 31536000)
	{
		force_https($duration, $this->request, $this->response);
	}

	//--------------------------------------------------------------------

	/**
	 * Provides a simple way to tie into the main CodeIgniter class and
	 * tell it how long to cache the current page for.
	 * 提供了一种简单的方法，可连接到主 CodeIgniter 类，并告诉它当前页面的缓存时长。
	 *
	 * @param integer $time
	 */
	protected function cachePage(int $time)
	{
		CodeIgniter::cache($time);
	}

	//--------------------------------------------------------------------

	/**
	 * Handles "auto-loading" helper files.
	 * 处理“自动加载”助手文件
	 *
	 * @deprecated Use `helper` function instead of using this method.
	 */
	protected function loadHelpers()
	{
		if (empty($this->helpers))
		{
			return;
		}

		helper($this->helpers);
	}

	//--------------------------------------------------------------------

	/**
	 * A shortcut to performing validation on input data. If validation
	 * is not successful, a $errors property will be set on this class.
	 * 对输入数据进行验证的快捷方式。如果验证失败，此类将设置 $errors 属性。
	 *
	 * @param array|string $rules
	 * @param array        $messages An array of custom error messages
	 *
	 * @return boolean
	 */
	protected function validate($rules, array $messages = []): bool
	{
		$this->validator = Services::validation();

		// If you replace the $rules array with the name of the group
		// 如果将$rules数组替换为组的名称
		if (is_string($rules))
		{
			$validation = config('Validation');

			// If the rule wasn't found in the \Config\Validation, we
			// should throw an exception so the developer can find it.
			// 如果在\配置\验证中没有发现规则,我们应该抛出一个异常,因此开发人员可以找到它。
			if (! isset($validation->$rules))
			{
				throw ValidationException::forRuleNotFound($rules);
			}

			// If no error message is defined, use the error message in the Config\Validation file
			// 如果没有定义错误消息，则使用Config\Validation文件中的错误消息。
			if (! $messages)
			{
				$errorName = $rules . '_errors';
				$messages  = $validation->$errorName ?? [];
			}

			$rules = $validation->$rules;
		}

		return $this->validator->withRequest($this->request)->setRules($rules, $messages)->run();
	}
}
