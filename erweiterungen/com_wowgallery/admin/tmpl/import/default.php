<?php
\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;

HTMLHelper::_('behavior.core');
?>
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card mt-4">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0"><span class="icon-upload"></span> <?php echo Text::_('COM_WOWGALLERY_IMPORT_JSON'); ?></h3>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <strong>Achtung:</strong>
                    Beim Importieren eines Backups werden vorhandene Alben (Anhand ihres Verzeichnispfads) und Bilder (Anhand ihres Dateinamens) 
                    automatisch <strong>aktualisiert und überschrieben</strong>. Fehlende Datensätze werden neu angelegt. 
                    <br><br>
                    <strong>Passwörter:</strong> Passwörter von geschützten Alben werden aus Sicherheitsgründen nicht exportiert und können nicht wiederhergestellt werden. 
                    Sie müssen nach einem Import manuell im betroffenen Album neu gesetzt werden!
                    <br><br>
                    <strong>Erstellungsdaten (Timestamps):</strong> Timestamps (Erstellt/Modifiziert am) werden exakt aus dem Backup übernommen und nicht auf das aktuelle Datum gesetzt.
                </div>

                <form action="<?php echo Route::_('index.php?option=com_wowgallery&task=import.import'); ?>" method="post" enctype="multipart/form-data" id="import-form">
                    
                    <div class="mb-3 mt-4">
                        <label for="import_file" class="form-label">WowGallery JSON-Backup auswählen (max 10MB)</label>
                        <input class="form-control" type="file" id="import_file" name="import_file" accept=".json,application/json" required>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">
                            <span class="icon-upload"></span> Jetzt importieren
                        </button>
                        <a href="index.php?option=com_wowgallery&view=dashboard" class="btn btn-secondary">Abbrechen</a>
                    </div>

                    <input type="hidden" name="task" value="import.import" />
                    <?php echo HTMLHelper::_('form.token'); ?>
                </form>
            </div>
        </div>
    </div>
</div>
