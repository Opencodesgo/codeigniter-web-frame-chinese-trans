<?php
/**
 * 测试，支持，配置，注册器
 */

namespace Tests\Support\Config;

/**
 * Class Registrar
 * 注册器类。
 *
 * Provides a basic registrar class for testing BaseConfig registration functions.
 * 提供一个基本注册器类，用于测试BaseConfig注册函数。
 */

class Registrar
{
	/**
	 * DB config array for testing purposes.
	 * 用于测试目的的DB配置数组
	 *
	 * @var array
	 */
	protected static $dbConfig = [
		'MySQLi'  => [
			'DSN'      => '',
			'hostname' => '127.0.0.1',
			'username' => 'root',
			'password' => '',
			'database' => 'test',
			'DBDriver' => 'MySQLi',
			'DBPrefix' => 'db_',
			'pConnect' => false,
			'DBDebug'  => (ENVIRONMENT !== 'production'),
			'charset'  => 'utf8',
			'DBCollat' => 'utf8_general_ci',
			'swapPre'  => '',
			'encrypt'  => false,
			'compress' => false,
			'strictOn' => false,
			'failover' => [],
			'port'     => 3306,
		],
		'Postgre' => [
			'DSN'      => '',
			'hostname' => 'localhost',
			'username' => 'postgres',
			'password' => 'postgres',
			'database' => 'test',
			'DBDriver' => 'Postgre',
			'DBPrefix' => 'db_',
			'pConnect' => false,
			'DBDebug'  => (ENVIRONMENT !== 'production'),
			'charset'  => 'utf8',
			'DBCollat' => 'utf8_general_ci',
			'swapPre'  => '',
			'encrypt'  => false,
			'compress' => false,
			'strictOn' => false,
			'failover' => [],
			'port'     => 5432,
		],
		'SQLite3' => [
			'DSN'      => '',
			'hostname' => 'localhost',
			'username' => '',
			'password' => '',
			'database' => 'database.db',
			'DBDriver' => 'SQLite3',
			'DBPrefix' => 'db_',
			'pConnect' => false,
			'DBDebug'  => (ENVIRONMENT !== 'production'),
			'charset'  => 'utf8',
			'DBCollat' => 'utf8_general_ci',
			'swapPre'  => '',
			'encrypt'  => false,
			'compress' => false,
			'strictOn' => false,
			'failover' => [],
			'port'     => 3306,
		],
		'SQLSRV'  => [
			'DSN'      => '',
			'hostname' => 'localhost',
			'username' => 'sa',
			'password' => '1Secure*Password1',
			'database' => 'test',
			'DBDriver' => 'SQLSRV',
			'DBPrefix' => 'db_',
			'pConnect' => false,
			'DBDebug'  => (ENVIRONMENT !== 'production'),
			'charset'  => 'utf8',
			'DBCollat' => 'utf8_general_ci',
			'swapPre'  => '',
			'encrypt'  => false,
			'compress' => false,
			'strictOn' => false,
			'failover' => [],
			'port'     => 1433,
		],
	];

	/**
	 * Override database config
	 * 覆盖数据库配置
	 *
	 * @return array
	 */
	public static function Database()
	{
		$config = [];

		// Under Github Actions, we can set an ENV var named 'DB'
		// so that we can test against multiple databases.
		// 在 GitHub Actions 中，我们可以设置一个名为 'DB' 的环境变量，以便测试多个数据库。
		if ($group = getenv('DB'))
		{
			if (! empty(self::$dbConfig[$group]))
			{
				$config['tests'] = self::$dbConfig[$group];
			}
		}

		return $config;
	}

}
