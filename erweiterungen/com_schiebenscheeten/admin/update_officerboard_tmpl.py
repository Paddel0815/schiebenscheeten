import os

f = r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\tmpl\officerboard\default.php"
with open(f, 'r', encoding='utf-8') as file:
    content = file.read()

content = content.replace("<th>Aktion</th>", "<th>Portrait</th>\n\t\t\t\t\t\t\t\t<th>Aktion</th>")

old_officer_td = '''									<td style="vertical-align: middle; white-space: nowrap;">
										<button type="button" class="btn btn-sm btn-danger retire-btn"'''

new_officer_td = '''									<td>
										<?php 
										$form = new \Joomla\CMS\Form\Form('mediaform_'.$officer->id);
										$form->load('<form><field name="officer_portrait_url['.$officer->id.']" type="media" directory="schiebenscheeten/portraits" /></form>');
										echo $form->getInput('officer_portrait_url['.$officer->id.']', null, $officer->portrait_url);
										?>
									</td>
									<td style="vertical-align: middle; white-space: nowrap;">
										<button type="button" class="btn btn-sm btn-danger retire-btn"'''

content = content.replace(old_officer_td, new_officer_td)

old_corporal_td = '''									<td style="vertical-align: middle;">
										<button type="button" class="btn btn-sm btn-danger retire-corporal-btn"'''

new_corporal_td = '''									<td>
										<?php 
										$form = new \Joomla\CMS\Form\Form('mediaform_corp_'.$corporal->id);
										$form->load('<form><field name="corporal_portrait_url['.$corporal->id.']" type="media" directory="schiebenscheeten/portraits" /></form>');
										echo $form->getInput('corporal_portrait_url['.$corporal->id.']', null, $corporal->portrait_url);
										?>
									</td>
									<td style="vertical-align: middle;">
										<button type="button" class="btn btn-sm btn-danger retire-corporal-btn"'''

content = content.replace(old_corporal_td, new_corporal_td)

old_corporal_rott = '''									<td style="vertical-align: middle;">
										<span class="schiebenscheeten-muted"><?php echo htmlspecialchars((string) $corporal->rott_title, ENT_QUOTES, 'UTF-8'); ?></span>
									</td>'''

new_corporal_rott = '''									<td style="vertical-align: middle;">
										<input type="hidden" name="corporal_id[]" value="<?php echo (int) $corporal->id; ?>">
										<span class="schiebenscheeten-muted"><?php echo htmlspecialchars((string) $corporal->rott_title, ENT_QUOTES, 'UTF-8'); ?></span>
									</td>'''

content = content.replace(old_corporal_rott, new_corporal_rott)

with open(f, 'w', encoding='utf-8') as file:
    file.write(content)