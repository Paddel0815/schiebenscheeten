<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;

class CountdownModel extends AdminModel
{
    public function getForm($data = [], $loadData = true)
    {
        $form = $this->loadForm(
            'com_schiebenscheeten.countdown',
            'countdown',
            ['control' => 'jform', 'load_data' => $loadData]
        );

        if (empty($form)) {
            return false;
        }

        return $form;
    }

    protected function loadFormData()
    {
        // Hole die Daten aus unserer Key-Value Tabelle
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select($db->quoteName(['einstellung_schluessel', 'einstellung_wert']))
            ->from($db->quoteName('#__schiebenscheeten_einstellungen'))
            ->where($db->quoteName('einstellung_gruppe') . ' = ' . $db->quote('countdown'));

        $db->setQuery($query);
        $results = $db->loadObjectList();

        $data = [];
        if ($results) {
            foreach ($results as $row) {
                // Map from "countdown_ziel_datum" to "einstellung_ziel_datum"
                $key = str_replace('countdown_', 'einstellung_', $row->einstellung_schluessel);
                $data[$key] = $row->einstellung_wert;
            }
        }

        return $data;
    }

    public function save($data)
    {
        $db = $this->getDatabase();

        // Mappe die Formularfelder zurück auf die DB Keys
        $fields = [
            'einstellung_ziel_datum' => 'countdown_ziel_datum',
            'einstellung_titel' => 'countdown_titel',
            'einstellung_vorher_text' => 'countdown_vorher_text',
            'einstellung_ablauf_text' => 'countdown_ablauf_text',
            'einstellung_farbe' => 'countdown_farbe',
            'einstellung_button_text' => 'countdown_button_text',
            'einstellung_button_url' => 'countdown_button_url'
        ];

        foreach ($fields as $formKey => $dbKey) {
            if (isset($data[$formKey])) {
                $value = $data[$formKey];

                // Check if it exists
                $query = $db->getQuery(true)
                    ->select('COUNT(*)')
                    ->from($db->quoteName('#__schiebenscheeten_einstellungen'))
                    ->where($db->quoteName('einstellung_schluessel') . ' = ' . $db->quote($dbKey));
                $db->setQuery($query);
                $exists = $db->loadResult();

                $updateQuery = $db->getQuery(true);
                if ($exists) {
                    $updateQuery->update($db->quoteName('#__schiebenscheeten_einstellungen'))
                        ->set($db->quoteName('einstellung_wert') . ' = ' . $db->quote($value))
                        ->where($db->quoteName('einstellung_schluessel') . ' = ' . $db->quote($dbKey));
                } else {
                    $updateQuery->insert($db->quoteName('#__schiebenscheeten_einstellungen'))
                        ->columns($db->quoteName(['einstellung_schluessel', 'einstellung_wert', 'einstellung_gruppe']))
                        ->values(
                            $db->quote($dbKey) . ', ' . 
                            $db->quote($value) . ', ' . 
                            $db->quote('countdown')
                        );
                }
                $db->setQuery($updateQuery);
                $db->execute();
            }
        }

        return true;
    }
}
