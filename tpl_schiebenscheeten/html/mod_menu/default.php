<?php
/**
 * @package     Joomla.Site
 * @subpackage  tpl_schiebenscheeten
 * @copyright   (C) 2026 Harpstedter Bürgerschützen
 */

defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;

$id = '';
if ($params->get('tag_id') != null) {
    $id = ' id="' . $params->get('tag_id') . '"';
}
?>
<ul<?php echo $id; ?>>
<?php
foreach ($list as $i => &$item)
{
    $class = '';
    if ($item->id == $active_id || ($item->type === 'alias' && $item->params->get('aliasoptions') == $active_id)) {
        $class .= ' active';
    }
    
    // Check if it has children
    $hasChildren = ($item->deeper);
    $liClass = $hasChildren ? 'has-dropdown' : '';
    
    echo '<li class="' . $liClass . '">';
    
    // Link output
    $linkClass = $class ? ' class="' . trim($class) . '"' : '';
    switch ($item->type)
    {
        case 'separator':
        case 'heading':
            $linktype = '<span class="nav-header"' . $linkClass . '>' . $item->title . '</span>';
            break;

        default:
            $linktype = '<a href="' . $item->flink . '"' . $linkClass . '>' . $item->title;
            if ($hasChildren) {
                $linktype .= ' <i class="fa-solid fa-chevron-down" style="font-size:0.7em; margin-left:3px;"></i>';
            }
            $linktype .= '</a>';
            break;
    }
    
    echo $linktype;

    if ($item->deeper) {
        echo '<ul class="dropdown">';
    } elseif ($item->shallower) {
        echo '</li>';
        echo str_repeat('</ul></li>', $item->level_diff);
    } else {
        echo '</li>';
    }
}
?>
</ul>
