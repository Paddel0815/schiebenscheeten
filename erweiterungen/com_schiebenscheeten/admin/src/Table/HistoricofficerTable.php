<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Table;

\defined('_JEXEC') or die;

use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

class HistoricofficerTable extends Table
{
	public function __construct(DatabaseDriver $db)
	{
		parent::__construct('#__schiebenscheeten_historic_officers', 'id', $db);
	}
}
