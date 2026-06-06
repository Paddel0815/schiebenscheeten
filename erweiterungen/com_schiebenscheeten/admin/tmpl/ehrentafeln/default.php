<?php
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;

HTMLHelper::_('bootstrap.tab');
?>

<form action="<?php echo Route::_('index.php?option=com_schiebenscheeten&view=ehrentafeln'); ?>" method="post" name="adminForm" id="adminForm">

    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-tabs" id="ehrentafelnTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="adult-tab" data-bs-toggle="tab" data-bs-target="#adult" type="button" role="tab" aria-controls="adult" aria-selected="true">
                        <span class="fa fa-crown"></span> Schützenkönige (Erwachsene)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="child-tab" data-bs-toggle="tab" data-bs-target="#child" type="button" role="tab" aria-controls="child" aria-selected="false">
                        <span class="fa fa-child"></span> Kinderkönige
                    </button>
                </li>
            </ul>

            <div class="tab-content mt-3" id="ehrentafelnTabsContent">
                
                <!-- TAB 1: ERWACHSENE -->
                <div class="tab-pane fade show active" id="adult" role="tabpanel" aria-labelledby="adult-tab">

                    <div class="mb-3 mt-3">
                        <a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=ehrentafel.add'); ?>" class="btn btn-success"><span class="fa fa-plus"></span> Neuen Schützenkönig anlegen</a>
                    </div>

                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Jahr</th>
                                <th>Name</th>
                                <th>Rott</th>
                                <th>Portrait</th>
                                <th>Plakette (Vorne)</th>
                                <th>Plakette (Hinten)</th>
                                <th>Aktion</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($this->adultKings)) : ?>
                                <tr><td colspan="6">Keine Könige gefunden.</td></tr>
                            <?php else : ?>
                                <?php foreach ($this->adultKings as $king) : ?>
                                    <tr>
                                        <td><strong><?php echo (int) $king->king_year; ?></strong></td>
                                        <td><?php echo htmlspecialchars($king->firstname . ' ' . $king->lastname); ?></td>
                                        <td><?php echo htmlspecialchars($king->rott_name ?: '-'); ?></td>
                                        <td><?php echo $king->portrait_url ? '<span class="badge bg-success">Ja</span>' : '<span class="badge bg-secondary">Nein</span>'; ?></td>
                                        <td><?php echo $king->plaque_front_url ? '<span class="badge bg-success">Ja</span>' : '<span class="badge bg-secondary">Nein</span>'; ?></td>
                                        <td><?php echo $king->plaque_back_url ? '<span class="badge bg-success">Ja</span>' : '<span class="badge bg-secondary">Nein</span>'; ?></td>
                                        <td>
                                            <a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=ehrentafel.edit&id=' . (int) $king->id); ?>" class="btn btn-sm btn-primary"><span class="fa fa-edit"></span> Medien bearbeiten</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- TAB 2: KINDER -->
                <div class="tab-pane fade" id="child" role="tabpanel" aria-labelledby="child-tab">
                    
                    <div class="mb-3 mt-3">
                        <a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=childking.add'); ?>" class="btn btn-success"><span class="fa fa-plus"></span> Neuen Kinderkönig anlegen</a>
                    </div>

                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Jahr</th>
                                <th>Name</th>
                                <th>Rott</th>
                                <th>Portrait</th>
                                <th>Plakette (Vorne)</th>
                                <th>Plakette (Hinten)</th>
                                <th>Aktion</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($this->childKings)) : ?>
                                <tr><td colspan="6">Keine Kinderkönige gefunden.</td></tr>
                            <?php else : ?>
                                <?php foreach ($this->childKings as $child) : ?>
                                    <tr>
                                        <td><strong><?php echo (int) $child->king_year; ?></strong></td>
                                        <td><?php echo htmlspecialchars($child->firstname . ' ' . $child->lastname); ?></td>
                                        <td><?php echo htmlspecialchars($child->rott_name ?: '-'); ?></td>
                                        <td><?php echo $child->portrait_url ? '<span class="badge bg-success">Ja</span>' : '<span class="badge bg-secondary">Nein</span>'; ?></td>
                                        <td><?php echo $child->plaque_front_url ? '<span class="badge bg-success">Ja</span>' : '<span class="badge bg-secondary">Nein</span>'; ?></td>
                                        <td><?php echo $child->plaque_back_url ? '<span class="badge bg-success">Ja</span>' : '<span class="badge bg-secondary">Nein</span>'; ?></td>
                                        <td>
                                            <a href="<?php echo Route::_('index.php?option=com_schiebenscheeten&task=childking.edit&id=' . (int) $child->id); ?>" class="btn btn-sm btn-primary"><span class="fa fa-edit"></span> Bearbeiten</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
    
    <input type="hidden" name="task" value="" />
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
