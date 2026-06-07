<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Table;

use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

class ScheduleTable extends Table
{
	public function __construct(DatabaseDriver $db)
	{
		parent::__construct('#__schiebenscheeten_schedules', 'id', $db);
	}
}
