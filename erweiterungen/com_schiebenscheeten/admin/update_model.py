import os
import re

f = r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\Model\OfficerboardModel.php"
with open(f, 'r', encoding='utf-8') as file:
    content = file.read()

# Add logic to save portrait_url for special roles
insertion_point = """		$query = $db->getQuery(true)
			->update($db->quoteName('#__schiebenscheeten_events'))"""

new_logic = """		// Save portrait_urls for special roles
		$roles = [
			'ensign_participant_id' => 'ensign_portrait_url',
			'tambour_participant_id' => 'tambour_portrait_url',
			'magistrat_direktor_id' => 'magistrat_direktor_portrait_url',
			'magistrat_buergermeister_id' => 'magistrat_buergermeister_portrait_url',
			'magistrat_stelv_buergermeister_id' => 'magistrat_stelv_buergermeister_portrait_url',
			'magistrat_magistrat_id' => 'magistrat_magistrat_portrait_url',
		];
		
		foreach ($roles as $id_field => $url_field) {
			if (!empty($data[$id_field]) && isset($data[$url_field])) {
				$pid = (int) $data[$id_field];
				$url = trim($data[$url_field]);
				if ($url === '') $url = null;
				
				$q = $db->getQuery(true)
					->update($db->quoteName('#__schiebenscheeten_participants'))
					->set($db->quoteName('portrait_url') . ' = ' . ($url === null ? 'NULL' : $db->quote($url)))
					->where($db->quoteName('id') . ' = ' . $pid);
				$db->setQuery($q)->execute();
			}
		}

		$query = $db->getQuery(true)
			->update($db->quoteName('#__schiebenscheeten_events'))"""

content = content.replace(insertion_point, new_logic)

with open(f, 'w', encoding='utf-8') as file:
    file.write(content)