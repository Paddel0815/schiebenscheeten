import os
import re

f = r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\tmpl\officerboard\default.php"
with open(f, 'r', encoding='utf-8') as file:
    content = file.read()

# Helper function to generate the media field snippet
def get_media_snippet(name, id_field):
    return f"""
							<div style="margin-top: 5px;">
								<?php
								${name}_portrait_url = '';
								foreach ($participants as $p) {{
									if ($p->id == $event->{id_field}) {{
										${name}_portrait_url = $p->portrait_url;
										break;
									}}
								}}
								$form = new \Joomla\CMS\Form\Form('mediaform_{name}');
								$form->load('<form><field name="{name}_portrait_url" type="media" directory="schiebenscheeten/portraits" /></form>');
								echo $form->getInput('{name}_portrait_url', null, ${name}_portrait_url);
								?>
							</div>"""

# Replace ensign
content = re.sub(
    r'(<select name="ensign_participant_id">.*?</select>\s*</label>)',
    r'\1' + get_media_snippet('ensign', 'ensign_participant_id').replace('\\', '\\\\'),
    content, flags=re.DOTALL
)

# Replace tambour
content = re.sub(
    r'(<select name="tambour_participant_id">.*?</select>\s*</label>)',
    r'\1' + get_media_snippet('tambour', 'tambour_participant_id').replace('\\', '\\\\'),
    content, flags=re.DOTALL
)

# Replace mag direktor
content = re.sub(
    r'(<select name="magistrat_direktor_id">.*?</select>\s*</label>)',
    r'\1' + get_media_snippet('magistrat_direktor', 'magistrat_direktor_id').replace('\\', '\\\\'),
    content, flags=re.DOTALL
)

# Replace mag buerger
content = re.sub(
    r'(<select name="magistrat_buergermeister_id">.*?</select>\s*</label>)',
    r'\1' + get_media_snippet('magistrat_buergermeister', 'magistrat_buergermeister_id').replace('\\', '\\\\'),
    content, flags=re.DOTALL
)

# Replace mag stelv
content = re.sub(
    r'(<select name="magistrat_stelv_buergermeister_id">.*?</select>\s*</label>)',
    r'\1' + get_media_snippet('magistrat_stelv_buergermeister', 'magistrat_stelv_buergermeister_id').replace('\\', '\\\\'),
    content, flags=re.DOTALL
)

# Replace mag magistrat
content = re.sub(
    r'(<select name="magistrat_magistrat_id">.*?</select>\s*</label>)',
    r'\1' + get_media_snippet('magistrat_magistrat', 'magistrat_magistrat_id').replace('\\', '\\\\'),
    content, flags=re.DOTALL
)

with open(f, 'w', encoding='utf-8') as file:
    file.write(content)