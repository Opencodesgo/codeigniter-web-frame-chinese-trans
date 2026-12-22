<?php
/**
 * 配置，服务
 */

namespace Config;

use CodeIgniter\Config\BaseService;

/**
 * Services Configuration file.
 * Services配置文件。
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 * 服务只是系统用于完成其工作而使用的其他类或库。
 * 这是CodeIgniter使用的,允许框架的核心在不影响您的应用程序的其余部分的情况下轻松地交换。
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 * 该文件包含任何特定于应用程序的服务,或者您可能需要的服务覆盖。
 */
class Services extends BaseService
{
	// public static function example($getShared = true)
	// {
	//     if ($getShared)
	//     {
	//         return static::getSharedInstance('example');
	//     }
	//
	//     return new \CodeIgniter\Example();
	// }
}
