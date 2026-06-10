<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Table;

\defined('_JEXEC') or die;

use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

class TagTable extends Table
{
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct('#__wowgallery_tags', 'id', $db);
    }
}
