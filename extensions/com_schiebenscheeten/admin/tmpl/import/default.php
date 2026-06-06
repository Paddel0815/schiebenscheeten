<?php

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$year = (int) Factory::getDate()->format('Y');
?>
<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=import.importCsv'); ?>" method="post" enctype="multipart/form-data">
	<p><?php echo Text::_('COM_SCHIEBENSCHEETEN_IMPORT_HELP'); ?></p>
	<div class="control-group">
		<label for="event_year"><?php echo Text::_('COM_SCHIEBENSCHEETEN_FIELD_EVENT_YEAR'); ?></label>
		<input type="number" min="1999" max="2100" name="event_year" id="event_year" value="<?php echo $year; ?>" required>
	</div>
	<div class="control-group">
		<label for="csv_file"><?php echo Text::_('COM_SCHIEBENSCHEETEN_IMPORT_UPLOAD'); ?></label>
		<input type="file" name="csv_file" id="csv_file" accept=".csv,text/csv" required>
	</div>
	<button type="submit" class="btn btn-primary"><span class="fa fa-upload" aria-hidden="true"></span> <?php echo Text::_('COM_SCHIEBENSCHEETEN_IMPORT_START'); ?></button>
	<?php echo HTMLHelper::_('form.token'); ?>
</form>
