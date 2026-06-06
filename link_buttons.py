import re

file = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\tmpl\ehrentafeln\default.php'

with open(file, 'r', encoding='utf-8') as f:
    content = f.read()

content = content.replace(
    '''<a href="#" class="btn btn-sm btn-primary" onclick="alert('Medien-Upload kommt im nächsten Schritt!');"><span class="fa fa-edit"></span> Medien bearbeiten</a>''',
    '''<a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=ehrentafel.edit&id=' . (int) ->id); ?>" class="btn btn-sm btn-primary"><span class="fa fa-edit"></span> Medien bearbeiten</a>'''
)

content = content.replace(
    '''<button type="button" class="btn btn-success" onclick="alert('Neuer Kinderkönig kommt im nächsten Schritt!');"><span class="fa fa-plus"></span> Neuen Kinderkönig anlegen</button>''',
    '''<a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=childking.add'); ?>" class="btn btn-success"><span class="fa fa-plus"></span> Neuen Kinderkönig anlegen</a>'''
)

content = content.replace(
    '''<a href="#" class="btn btn-sm btn-primary" onclick="alert('Bearbeiten kommt im nächsten Schritt!');"><span class="fa fa-edit"></span> Bearbeiten</a>''',
    '''<a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=childking.edit&id=' . (int) ->id); ?>" class="btn btn-sm btn-primary"><span class="fa fa-edit"></span> Bearbeiten</a>'''
)

with open(file, 'w', encoding='utf-8') as f:
    f.write(content)

print("Buttons linked!")
