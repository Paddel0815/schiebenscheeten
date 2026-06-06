<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Table;

use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

class ParticipantTable extends Table
{
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct('#__schiebenscheeten_participants', 'id', $db);
    }
}
