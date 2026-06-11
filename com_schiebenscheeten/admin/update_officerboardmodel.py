import os

f = r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\Model\OfficerboardModel.php"
with open(f, 'r', encoding='utf-8') as file:
    content = file.read()

# Add portrait_url to select
content = content.replace("->select($db->quoteName(['eo.status_code', 'eo.officer_order', 'eo.officer_rank_title']))", "->select($db->quoteName(['eo.status_code', 'eo.officer_order', 'eo.officer_rank_title', 'eo.portrait_url']))")

old_officer_loop = """		if (!empty($data['officer_id']) && is_array($data['officer_id'])) {
			foreach ($data['officer_id'] as $idx => $pid) {
				$pid = (int) $pid;
				$order = !empty($data['officer_order'][$idx]) ? (int) $data['officer_order'][$idx] : null;
				$rankTitle = !empty($data['officer_rank_title'][$idx]) ? trim($data['officer_rank_title'][$idx]) : null;
				
				$query = $db->getQuery(true)
					->update($db->quoteName('#__schiebenscheeten_event_officers'))
					->set($db->quoteName('officer_order') . ' = ' . ($order === null ? 'NULL' : $order))
					->set($db->quoteName('officer_rank_title') . ' = ' . ($rankTitle === null ? 'NULL' : $db->quote($rankTitle)))
					->where($db->quoteName('participant_id') . ' = ' . $pid)
					->where($db->quoteName('event_year') . ' = ' . $eventYear);
				$db->setQuery($query)->execute();
			}
		}"""

new_officer_loop = """		if (!empty($data['officer_id']) && is_array($data['officer_id'])) {
			foreach ($data['officer_id'] as $idx => $pid) {
				$pid = (int) $pid;
				$order = !empty($data['officer_order'][$idx]) ? (int) $data['officer_order'][$idx] : null;
				$rankTitle = !empty($data['officer_rank_title'][$idx]) ? trim($data['officer_rank_title'][$idx]) : null;
				$portraitUrl = isset($data['officer_portrait_url'][$pid]) ? trim($data['officer_portrait_url'][$pid]) : null;
				if ($portraitUrl === '') $portraitUrl = null;
				
				$query = $db->getQuery(true)
					->update($db->quoteName('#__schiebenscheeten_event_officers'))
					->set($db->quoteName('officer_order') . ' = ' . ($order === null ? 'NULL' : $order))
					->set($db->quoteName('officer_rank_title') . ' = ' . ($rankTitle === null ? 'NULL' : $db->quote($rankTitle)))
					->set($db->quoteName('portrait_url') . ' = ' . ($portraitUrl === null ? 'NULL' : $db->quote($portraitUrl)))
					->where($db->quoteName('participant_id') . ' = ' . $pid)
					->where($db->quoteName('event_year') . ' = ' . $eventYear);
				$db->setQuery($query)->execute();

				$query = $db->getQuery(true)
					->update($db->quoteName('#__schiebenscheeten_participants'))
					->set($db->quoteName('portrait_url') . ' = ' . ($portraitUrl === null ? 'NULL' : $db->quote($portraitUrl)))
					->where($db->quoteName('id') . ' = ' . $pid);
				$db->setQuery($query)->execute();
			}
		}

		if (!empty($data['corporal_id']) && is_array($data['corporal_id'])) {
			foreach ($data['corporal_id'] as $pid) {
				$pid = (int) $pid;
				$portraitUrl = isset($data['corporal_portrait_url'][$pid]) ? trim($data['corporal_portrait_url'][$pid]) : null;
				if ($portraitUrl === '') $portraitUrl = null;
				
				$query = $db->getQuery(true)
					->update($db->quoteName('#__schiebenscheeten_event_officers'))
					->set($db->quoteName('portrait_url') . ' = ' . ($portraitUrl === null ? 'NULL' : $db->quote($portraitUrl)))
					->where($db->quoteName('participant_id') . ' = ' . $pid)
					->where($db->quoteName('event_year') . ' = ' . $eventYear);
				$db->setQuery($query)->execute();

				$query = $db->getQuery(true)
					->update($db->quoteName('#__schiebenscheeten_participants'))
					->set($db->quoteName('portrait_url') . ' = ' . ($portraitUrl === null ? 'NULL' : $db->quote($portraitUrl)))
					->where($db->quoteName('id') . ' = ' . $pid);
				$db->setQuery($query)->execute();
			}
		}"""

content = content.replace(old_officer_loop, new_officer_loop)

old_promote = """		$query = $db->getQuery(true)
			->insert($db->quoteName('#__schiebenscheeten_event_officers'))
			->columns($db->quoteName(['event_year', 'participant_id', 'status_code', 'firstname', 'lastname', 'rott_id']))
			->values($eventYear . ', ' . $participantId . ', ' . $db->quote('O') . ', ' . cloneValueOrNull($db, $participant->firstname) . ', ' . cloneValueOrNull($db, $participant->lastname) . ', ' . ($participant->current_rott_id ? (int)$participant->current_rott_id : 'NULL'));"""

new_promote = """		$query = $db->getQuery(true)
			->insert($db->quoteName('#__schiebenscheeten_event_officers'))
			->columns($db->quoteName(['event_year', 'participant_id', 'status_code', 'firstname', 'lastname', 'rott_id', 'portrait_url']))
			->values($eventYear . ', ' . $participantId . ', ' . $db->quote('O') . ', ' . cloneValueOrNull($db, $participant->firstname) . ', ' . cloneValueOrNull($db, $participant->lastname) . ', ' . ($participant->current_rott_id ? (int)$participant->current_rott_id : 'NULL') . ', ' . cloneValueOrNull($db, $participant->portrait_url));"""

old_promote_corp = """		$query = $db->getQuery(true)
			->insert($db->quoteName('#__schiebenscheeten_event_officers'))
			->columns($db->quoteName(['event_year', 'participant_id', 'status_code', 'firstname', 'lastname', 'rott_id']))
			->values($eventYear . ', ' . $participantId . ', ' . $db->quote('K') . ', ' . cloneValueOrNull($db, $participant->firstname) . ', ' . cloneValueOrNull($db, $participant->lastname) . ', ' . ($participant->current_rott_id ? (int)$participant->current_rott_id : 'NULL'));"""

new_promote_corp = """		$query = $db->getQuery(true)
			->insert($db->quoteName('#__schiebenscheeten_event_officers'))
			->columns($db->quoteName(['event_year', 'participant_id', 'status_code', 'firstname', 'lastname', 'rott_id', 'portrait_url']))
			->values($eventYear . ', ' . $participantId . ', ' . $db->quote('K') . ', ' . cloneValueOrNull($db, $participant->firstname) . ', ' . cloneValueOrNull($db, $participant->lastname) . ', ' . ($participant->current_rott_id ? (int)$participant->current_rott_id : 'NULL') . ', ' . cloneValueOrNull($db, $participant->portrait_url));"""

content = content.replace(old_promote, new_promote)
content = content.replace(old_promote_corp, new_promote_corp)

with open(f, 'w', encoding='utf-8') as file:
    file.write(content)