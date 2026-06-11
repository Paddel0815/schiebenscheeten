<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Table;

use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

class ChildKingTable extends Table
{
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct('#__schiebenscheeten_child_kings', 'id', $db);
    }
}
