<?php namespace Tests\Support\Models;

/**
 * 测试，支持，模型，事件模型
 */

use CodeIgniter\Model;

class EventModel extends Model
{
	protected $table = 'user';

	protected $returnType = 'array';

	protected $useSoftDeletes = false;

	protected $dateFormat = 'datetime';

	protected $allowedFields = [
		'name',
		'email',
		'country',
		'deleted_at',
	];

	protected $beforeInsert = ['beforeInsertMethod'];
	protected $afterInsert  = ['afterInsertMethod'];
	protected $beforeUpdate = ['beforeUpdateMethod'];
	protected $afterUpdate  = ['afterUpdateMethod'];
	protected $beforeDelete = ['beforeDeleteMethod'];
	protected $afterDelete  = ['afterDeleteMethod'];
	protected $beforeFind   = ['beforeFindMethod'];
	protected $afterFind    = ['afterFindMethod'];

	// Cache of the most recent eventData from a trigger
	// 缓存来自触发器的最新事件数据
	public $eventData;

	// Testing directive to set $returnData on beforeFind event
	// 在beforeFind事件上设置$returnData的测试指令
	public $beforeFindReturnData = false;

	// Holds stuff for testing events
	// 保存测试事件的内容
	protected $tokens = [];

	protected function beforeInsertMethod(array $data)
	{
		$this->tokens[]  = 'beforeInsert';
		$this->eventData = $data;

		return $data;
	}

	protected function afterInsertMethod(array $data)
	{
		$this->tokens[]  = 'afterInsert';
		$this->eventData = $data;

		return $data;
	}

	protected function beforeUpdateMethod(array $data)
	{
		$this->tokens[]  = 'beforeUpdate';
		$this->eventData = $data;

		return $data;
	}

	protected function afterUpdateMethod(array $data)
	{
		$this->tokens[]  = 'afterUpdate';
		$this->eventData = $data;

		return $data;
	}

	protected function beforeDeleteMethod(array $data)
	{
		$this->tokens[]  = 'beforeDelete';
		$this->eventData = $data;

		return $data;
	}

	protected function afterDeleteMethod(array $data)
	{
		$this->tokens[]  = 'afterDelete';
		$this->eventData = $data;

		return $data;
	}

	protected function beforeFindMethod(array $data)
	{
		$this->tokens[]  = 'beforeFind';
		$this->eventData = $data;

		if ($this->beforeFindReturnData)
		{
			$data['data']       = 'foobar';
			$data['returnData'] = true;
		}

		return $data;
	}

	protected function afterFindMethod(array $data)
	{
		$this->tokens[]  = 'afterFind';
		$this->eventData = $data;

		return $data;
	}

	public function hasToken(string $token)
	{
		return in_array($token, $this->tokens);
	}

}
