<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Extension\MVCComponent;

class SchiebenscheetenComponent extends MVCComponent
{
    public function registerSubmenu($menu, $vName)
    {
        $menu->addSubmenu('Teilnehmer (Melderegister)', 'index.php?option=com_schiebenscheeten&view=participants', $vName === 'participants');
        $menu->addSubmenu('Ehrentafeln (Könige)', 'index.php?option=com_schiebenscheeten&view=ehrentafeln', $vName === 'ehrentafeln');
        $menu->addSubmenu('Historie (Offiziere & Korporale)', 'index.php?option=com_schiebenscheeten&view=historicofficers', $vName === 'historicofficers');
        $menu->addSubmenu('Rott-Karte', 'index.php?option=com_schiebenscheeten&view=map', $vName === 'map');
        $menu->addSubmenu('Adressen (Liste)', 'index.php?option=com_schiebenscheeten&view=addresses', $vName === 'addresses');
        $menu->addSubmenu('Ausmarsch', 'index.php?option=com_schiebenscheeten&view=dashboard', $vName === 'dashboard');
    }
}
