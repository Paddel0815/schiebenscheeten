<?php
\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;

HTMLHelper::_('behavior.keepalive');
HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('behavior.calendar'); // Ensure calendar scripts are loaded
?>

<div class="hero-sub" style="background-image: url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=1600');">
    <div class="hero-sub-content">
        <h1>News &amp; Termine</h1>
        <div class="breadcrumb">
            <a href="index.php">Startseite</a> &raquo; <a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=rott&id=' . $this->item['rott_id']); ?>"><?php echo htmlspecialchars($this->rottTitle ?? 'Rott'); ?></a> &raquo; <span>Eintrag bearbeiten</span>
        </div>
    </div>
</div>

<div class="page-wrap container">
    <div class="layout-grid">
        
        <div class="content-area" style="grid-column: 1 / -1; max-width: 800px; margin: 0 auto; width: 100%;">
            
            <div class="sidebar-widget">
                <h3><i class="fa-solid fa-bullhorn" style="color: var(--h-gold); margin-right: 10px;"></i> Neuer Eintrag für <?php echo htmlspecialchars($this->rottTitle ?? 'Rott'); ?></h3>
                <p style="margin-bottom: 30px; color: var(--h-text-light);">Erstellen Sie hier eine neue Meldung oder einen Termin für Ihr Rott.</p>
                
                <form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=rottnewsedit.save'); ?>" method="post" id="adminForm" class="form-validate">
                    
                    <fieldset>
                        <div style="margin-bottom: 20px;">
                            <?php echo $this->form->renderField('type'); ?>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <?php echo $this->form->renderField('title'); ?>
                        </div>
                        <div style="margin-bottom: 20px;" class="event-date-field">
                            <?php echo $this->form->renderField('event_date'); ?>
                        </div>
                        <div style="margin-bottom: 20px;" class="event-location-field">
                            <?php echo $this->form->renderField('location'); ?>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <?php echo $this->form->renderField('description'); ?>
                        </div>
                    </fieldset>

                    <div style="margin-top: 30px; border-top: 1px solid var(--h-silver); padding-top: 20px; display: flex; gap: 15px;">
                        <button type="submit" class="btn btn-primary validate"><i class="fa-solid fa-check"></i> Speichern</button>
                        <a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=rott&id=' . $this->item['rott_id']); ?>" class="btn btn-outline"><i class="fa-solid fa-xmark"></i> Abbrechen</a>
                    </div>

                    <input type="hidden" name="jform[id]" value="<?php echo (int) ($this->item['id'] ?? 0); ?>" />
                    <input type="hidden" name="jform[rott_id]" value="<?php echo (int) $this->item['rott_id']; ?>" />
                    <input type="hidden" name="task" value="rottnewsedit.save" />
                    <?php echo HTMLHelper::_('form.token'); ?>
                </form>
            </div>
            
        </div>
        
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('jform_type');
    const dateField = document.querySelector('.event-date-field');
    const locField = document.querySelector('.event-location-field');

    function toggleFields() {
        if (typeSelect.value === 'event') {
            dateField.style.display = 'block';
            locField.style.display = 'block';
        } else {
            dateField.style.display = 'none';
            locField.style.display = 'none';
        }
    }

    if (typeSelect) {
        typeSelect.addEventListener('change', toggleFields);
        toggleFields(); // Init
    }
});
</script>
