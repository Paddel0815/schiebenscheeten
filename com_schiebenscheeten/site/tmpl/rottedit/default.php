<?php
\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;

HTMLHelper::_('behavior.keepalive');
HTMLHelper::_('behavior.formvalidator');
?>

<div class="hero-sub" style="background-image: url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=1600');">
    <div class="hero-sub-content">
        <h1>Rott Inhalte bearbeiten</h1>
        <div class="breadcrumb">
            <a href="index.php">Startseite</a> &raquo; <a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=rott&id=' . $this->item['id']); ?>"><?php echo htmlspecialchars($this->item['title'] ?? 'Rott'); ?></a> &raquo; <span>Bearbeiten</span>
        </div>
    </div>
</div>

<div class="page-wrap container">
    <div class="layout-grid">
        
        <div class="content-area" style="grid-column: 1 / -1; max-width: 800px; margin: 0 auto; width: 100%;">
            
            <div class="sidebar-widget">
                <h3><i class="fa-solid fa-pen-to-square" style="color: var(--h-gold); margin-right: 10px;"></i> Inhalte für <?php echo htmlspecialchars($this->item['title'] ?? 'Rott'); ?></h3>
                <p style="margin-bottom: 30px; color: var(--h-text-light);">Hier können Sie als Rott-Webmaster die Texte und Bilder Ihres Rotts anpassen.</p>
                
                <form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=rottedit.save'); ?>" method="post" id="adminForm" class="form-validate">
                    
                    <fieldset>
                        <div style="margin-bottom: 20px;">
                            <?php echo $this->form->renderField('title'); ?>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <?php echo $this->form->renderField('meeting_place'); ?>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <?php echo $this->form->renderField('image_url'); ?>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <?php echo $this->form->renderField('description'); ?>
                        </div>
                    </fieldset>

                    <div style="margin-top: 30px; border-top: 1px solid var(--h-silver); padding-top: 20px; display: flex; gap: 15px;">
                        <button type="submit" class="btn btn-primary validate"><i class="fa-solid fa-check"></i> Speichern</button>
                        <a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=rott&id=' . $this->item['id']); ?>" class="btn btn-outline"><i class="fa-solid fa-xmark"></i> Abbrechen</a>
                    </div>

                    <input type="hidden" name="jform[id]" value="<?php echo (int) $this->item['id']; ?>" />
                    <input type="hidden" name="task" value="rottedit.save" />
                    <?php echo HTMLHelper::_('form.token'); ?>
                </form>
            </div>
            
        </div>
        
    </div>
</div>
