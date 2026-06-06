import os

def write_file(path, content):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, 'w', encoding='utf-8') as f:
        f.write(content.strip())

base_dir = r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten"

# --- 1. XML Form: Ehrentafel (Erwachsene) ---
write_file(os.path.join(base_dir, "admin/forms/ehrentafel.xml"), '''
<?xml version="1.0" encoding="utf-8"?>
<form>
    <fieldset name="details">
        <field name="id" type="hidden" />
        <field name="king_year_override" type="text" label="Angezeigtes Jahr (Override)" description="Z.B. '?' für historische Könige ohne exaktes Jahr. Leer lassen für normales Jahr." />
        <field name="portrait_url" type="media" directory="schiebenscheeten/portraits" label="Portrait-Foto" description="Bild des Königs auswählen oder hochladen." />
        <field name="plaque_front_url" type="media" directory="schiebenscheeten/plaketten" label="Plakette (Vorderseite)" />
        <field name="plaque_back_url" type="media" directory="schiebenscheeten/plaketten" label="Plakette (Rückseite)" />
    </fieldset>
</form>
''')

# --- 2. Model: EhrentafelModel ---
write_file(os.path.join(base_dir, "admin/src/Model/EhrentafelModel.php"), '''
<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

use Joomla\CMS\MVC\Model\AdminModel;

class EhrentafelModel extends AdminModel
{
    public function getTable( = 'Participant',  = 'Administrator',  = [])
    {
        return parent::getTable(, , );
    }

    public function getForm( = [],  = true)
    {
         = ->loadForm('com_schiebenscheeten.ehrentafel', 'ehrentafel', ['control' => 'jform', 'load_data' => ]);
        return ;
    }

    protected function loadFormData()
    {
         = ->getItem();
        return ;
    }
}
''')

# --- 3. View: Ehrentafel/HtmlView.php ---
write_file(os.path.join(base_dir, "admin/src/View/Ehrentafel/HtmlView.php"), '''
<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Ehrentafel;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
    protected ;
    protected ;

    public function display( = null)
    {
        ->form = ->get('Form');
        ->item = ->get('Item');

        ->addToolbar();
        parent::display();
    }

    protected function addToolbar()
    {
        ToolbarHelper::title('Schützenkönig Medien bearbeiten', 'camera');
        ToolbarHelper::save('ehrentafel.save');
        ToolbarHelper::cancel('ehrentafel.cancel', 'JTOOLBAR_CLOSE');
    }
}
''')

# --- 4. Layout: ehrentafel/edit.php ---
write_file(os.path.join(base_dir, "admin/tmpl/ehrentafel/edit.php"), '''
<?php
defined('_JEXEC') or die;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;

HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('bootstrap.renderModal');
?>

<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&layout=edit&id=' . (int) ->item->id); ?>" method="post" name="adminForm" id="item-form" class="form-validate">

    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title"><?php echo htmlspecialchars(->item->firstname . ' ' . ->item->lastname); ?> (König <?php echo ->item->king_year; ?>)</h3>
                    <p class="text-muted">Lade hier historische Medien hoch oder wähle sie aus. Die Bilder werden automatisch in der interaktiven Ehrentafel auf der Website angezeigt.</p>
                    <hr>
                    <?php echo ->form->renderField('king_year_override'); ?>
                    <?php echo ->form->renderField('portrait_url'); ?>
                    <?php echo ->form->renderField('plaque_front_url'); ?>
                    <?php echo ->form->renderField('plaque_back_url'); ?>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="task" value="" />
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
''')

# --- 5. Controller: EhrentafelController ---
write_file(os.path.join(base_dir, "admin/src/Controller/EhrentafelController.php"), '''
<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

use Joomla\CMS\MVC\Controller\FormController;

class EhrentafelController extends FormController
{
    protected  = 'ehrentafeln';
}
''')


# --- 1. XML Form: Childking (Kinderkönige) ---
write_file(os.path.join(base_dir, "admin/forms/childking.xml"), '''
<?xml version="1.0" encoding="utf-8"?>
<form>
    <fieldset name="details">
        <field name="id" type="hidden" />
        <field name="king_year" type="number" required="true" label="Jahr" description="Das Schützenfestjahr" />
        <field name="name" type="text" required="true" label="Name des Kinderkönigs" />
        <field name="portrait_url" type="media" directory="schiebenscheeten/kinderkoenige/portraits" label="Portrait-Foto" />
        <field name="plaque_front_url" type="media" directory="schiebenscheeten/kinderkoenige/plaketten" label="Plakette (Vorderseite)" />
        <field name="plaque_back_url" type="media" directory="schiebenscheeten/kinderkoenige/plaketten" label="Plakette (Rückseite)" />
    </fieldset>
</form>
''')

# --- 2. Model: ChildkingModel ---
write_file(os.path.join(base_dir, "admin/src/Model/ChildkingModel.php"), '''
<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

use Joomla\CMS\MVC\Model\AdminModel;

class ChildkingModel extends AdminModel
{
    public function getTable( = 'ChildKing',  = 'Administrator',  = [])
    {
        return parent::getTable(, , );
    }

    public function getForm( = [],  = true)
    {
         = ->loadForm('com_schiebenscheeten.childking', 'childking', ['control' => 'jform', 'load_data' => ]);
        return ;
    }

    protected function loadFormData()
    {
         = ->getItem();
        return ;
    }
}
''')

# --- 3. View: Childking/HtmlView.php ---
write_file(os.path.join(base_dir, "admin/src/View/Childking/HtmlView.php"), '''
<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Childking;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
    protected ;
    protected ;

    public function display( = null)
    {
        ->form = ->get('Form');
        ->item = ->get('Item');

        ->addToolbar();
        parent::display();
    }

    protected function addToolbar()
    {
         = (->item->id == 0);
        ToolbarHelper::title( ? 'Neuer Kinderkönig' : 'Kinderkönig bearbeiten', 'child');
        ToolbarHelper::save('childking.save');
        ToolbarHelper::cancel('childking.cancel', 'JTOOLBAR_CLOSE');
    }
}
''')

# --- 4. Layout: childking/edit.php ---
write_file(os.path.join(base_dir, "admin/tmpl/childking/edit.php"), '''
<?php
defined('_JEXEC') or die;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;

HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('bootstrap.renderModal');
?>

<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&layout=edit&id=' . (int) ->item->id); ?>" method="post" name="adminForm" id="item-form" class="form-validate">

    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Kinderkönig Daten</h3>
                    <hr>
                    <?php echo ->form->renderField('king_year'); ?>
                    <?php echo ->form->renderField('name'); ?>
                    <?php echo ->form->renderField('portrait_url'); ?>
                    <?php echo ->form->renderField('plaque_front_url'); ?>
                    <?php echo ->form->renderField('plaque_back_url'); ?>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="task" value="" />
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
''')

# --- 5. Controller: ChildkingController ---
write_file(os.path.join(base_dir, "admin/src/Controller/ChildkingController.php"), '''
<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

use Joomla\CMS\MVC\Controller\FormController;

class ChildkingController extends FormController
{
    protected  = 'ehrentafeln';
}
''')

print("All edit views created!")
