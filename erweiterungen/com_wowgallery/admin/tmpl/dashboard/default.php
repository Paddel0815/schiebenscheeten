<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

HTMLHelper::_('behavior.core');
HTMLHelper::_('bootstrap.modal'); // Ensure modal works

$stats = $this->stats;
$failedJobs = $this->failedJobs;
$recentActivity = $this->recentActivity;

function formatBytes($bytes) {
    if ($bytes === 0) return '0 B';
    $k = 1024;
    $sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
    $i = floor(log($bytes) / log($k));
    return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}

?>

<!-- Quick Links -->
<div class="row mb-4">
    <div class="col-md-4">
        <a href="index.php?option=com_config&view=component&component=com_wowgallery" class="card bg-light text-dark text-decoration-none shadow-sm h-100 btn-light">
            <div class="card-body d-flex align-items-center">
                <span class="icon-cog fs-2 me-3 text-secondary"></span>
                <div>
                    <h5 class="card-title mb-1"><?php echo Text::_('COM_WOWGALLERY_CONFIG_LABEL'); ?></h5>
                    <div class="small text-muted"><?php echo Text::_('COM_WOWGALLERY_CONFIG_DESC'); ?></div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="index.php?option=com_wowgallery&view=album&layout=edit" class="card bg-light text-dark text-decoration-none shadow-sm h-100 btn-light">
            <div class="card-body d-flex align-items-center">
                <span class="icon-plus fs-2 me-3 text-success"></span>
                <div>
                    <h5 class="card-title mb-1"><?php echo Text::_('COM_WOWGALLERY_NEW_ALBUM'); ?></h5>
                    <div class="small text-muted">Legen Sie ein neues Galerie-Album an.</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="#modal-shortcode-guide" data-bs-toggle="modal" class="card bg-light text-dark text-decoration-none shadow-sm h-100 btn-light">
            <div class="card-body d-flex align-items-center">
                <span class="icon-book fs-2 me-3 text-info"></span>
                <div>
                    <h5 class="card-title mb-1"><?php echo Text::_('COM_WOWGALLERY_GUIDE_HEADER'); ?></h5>
                    <div class="small text-muted">Shortcodes & Parameter Referenz anzeigen.</div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Stats row -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="fs-1 fw-bold text-white lh-1"><?php echo $stats->albums; ?></div>
                <div class="text-white opacity-75 small text-uppercase fw-semibold mt-2"><?php echo Text::_('COM_WOWGALLERY_DASHBOARD_ALBUMS'); ?></div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between border-top-0" style="background: rgba(0,0,0,0.1);">
                <a class="small text-white text-decoration-none stretched-link fw-semibold" href="index.php?option=com_wowgallery&view=albums"><?php echo Text::_('JGLOBAL_VIEW_DETAILS'); ?></a>
                <div class="small text-white"><span class="icon-angle-right"></span></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="fs-1 fw-bold text-white lh-1"><?php echo $stats->images; ?></div>
                <div class="text-white opacity-75 small text-uppercase fw-semibold mt-2"><?php echo Text::_('COM_WOWGALLERY_DASHBOARD_IMAGES'); ?></div>
                <div class="text-white opacity-50 small mt-1"><?php echo formatBytes($stats->total_size); ?></div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between border-top-0" style="background: rgba(0,0,0,0.1);">
                <a class="small text-white text-decoration-none stretched-link fw-semibold" href="index.php?option=com_wowgallery&view=images"><?php echo Text::_('JGLOBAL_VIEW_DETAILS'); ?></a>
                <div class="small text-white"><span class="icon-angle-right"></span></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="fs-1 fw-bold text-white lh-1"><?php echo formatBytes($stats->cache_size); ?></div>
                <div class="text-white opacity-75 small text-uppercase fw-semibold mt-2"><?php echo Text::_('COM_WOWGALLERY_DASHBOARD_CACHE'); ?></div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between border-top-0" style="background: rgba(0,0,0,0.1);">
                <a class="small text-white text-decoration-none stretched-link fw-semibold" href="index.php?option=com_wowgallery&task=albums.clearCache"><?php echo Text::_('COM_WOWGALLERY_CLEAR_CACHE'); ?></a>
                <div class="small text-white"><span class="icon-trash"></span></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card <?php echo $stats->failed_jobs > 0 ? 'bg-danger' : 'bg-info'; ?> text-white border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="fs-1 fw-bold text-white lh-1"><?php echo $stats->pending_jobs; ?></div>
                <div class="text-white opacity-75 small text-uppercase fw-semibold mt-2"><?php echo Text::_('COM_WOWGALLERY_DASHBOARD_PENDING'); ?></div>
                <div class="text-white opacity-75 small mt-1"><?php echo $stats->failed_jobs; ?> <?php echo Text::_('COM_WOWGALLERY_DASHBOARD_FAILED'); ?></div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between border-top-0" style="background: rgba(0,0,0,0.1);">
                <?php if ($stats->pending_jobs == 0): ?>
                    <a class="small text-white text-decoration-none stretched-link fw-semibold" href="index.php?option=com_wowgallery&task=albums.syncAll"><?php echo Text::_('COM_WOWGALLERY_SYNC_ALL'); ?></a>
                    <div class="small text-white"><span class="icon-loop"></span></div>
                <?php else: ?>
                    <span class="small text-white fw-semibold">
                        <span class="icon-loop me-1 fa-spin"></span>
                        <?php echo Text::_('COM_WOWGALLERY_SYNC_QUEUE'); ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- System Health -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0"><span class="icon-dashboard me-2 text-primary"></span>System Health</h5>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>PHP Version</span>
                    <span><?php echo $stats->health['php_version']; ?></span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>GD Library</span>
                    <?php if ($stats->health['gd']): ?>
                        <span class="badge bg-success"><span class="icon-check"></span> Aktiv</span>
                    <?php else: ?>
                        <span class="badge bg-danger"><span class="icon-times"></span> Inaktiv</span>
                    <?php endif; ?>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>ImageMagick (Imagick)</span>
                    <?php if ($stats->health['imagick']): ?>
                        <span class="badge bg-success"><span class="icon-check"></span> Aktiv</span>
                    <?php else: ?>
                        <span class="badge bg-secondary"><span class="icon-minus"></span> Inaktiv (Optional)</span>
                    <?php endif; ?>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>Max Upload Size</span>
                    <span><?php echo $stats->health['upload_raw']; ?></span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>Memory Limit</span>
                    <span><?php echo $stats->health['memory_raw']; ?></span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>Cache Beschreibbar</span>
                    <?php if ($stats->health['cache_writable']): ?>
                        <span class="badge bg-success"><span class="icon-check"></span> Beschreibbar</span>
                    <?php else: ?>
                        <span class="badge bg-danger"><span class="icon-times"></span> Keine Schreibrechte</span>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0"><span class="icon-history me-2 text-primary"></span>Zuletzt modifizierte Alben</h5>
            </div>
            <div class="list-group list-group-flush">
                <?php if (empty($recentActivity)): ?>
                    <div class="list-group-item text-muted text-center py-4">
                        Keine Alben vorhanden.
                    </div>
                <?php else: ?>
                    <?php foreach ($recentActivity as $album): ?>
                        <a href="index.php?option=com_wowgallery&task=album.edit&id=<?php echo $album->id; ?>" class="list-group-item list-group-item-action d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <?php if (!empty($album->cover_image)): ?>
                                    <?php 
                                        $coverSrc = $album->cover_image;
                                        if (strpos($coverSrc, '/') === false && !empty($album->folder_path)) {
                                            $coverSrc = Uri::root() . ltrim($album->folder_path, '/') . '/' . $coverSrc;
                                        } elseif (!preg_match('/^https?:\/\//', $coverSrc)) {
                                            $coverSrc = Uri::root() . ltrim($coverSrc, '/');
                                        }
                                    ?>
                                    <div style="width: 48px; height: 48px; background-image: url('<?php echo htmlspecialchars($coverSrc, ENT_QUOTES, 'UTF-8'); ?>'); background-size: cover; background-position: center; border-radius: 4px;"></div>
                                <?php else: ?>
                                    <div class="bg-light text-muted d-flex align-items-center justify-content-center border" style="width: 48px; height: 48px; border-radius: 4px;">
                                        <span class="icon-image fs-4"></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <h6 class="mb-1 text-truncate"><?php echo $this->escape($album->title); ?></h6>
                                <div class="small text-muted d-flex justify-content-between">
                                    <span><?php echo (int) $album->image_count; ?> Bilder</span>
                                    <span>Sync: <?php echo !empty($album->last_sync) ? HTMLHelper::_('date', $album->last_sync, Text::_('DATE_FORMAT_LC2')) : 'Niemals'; ?></span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($failedJobs)): ?>
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-danger">
            <div class="card-header bg-danger text-white">
                <h4 class="card-title mb-0"><span class="icon-warning"></span> <?php echo Text::_('COM_WOWGALLERY_DASHBOARD_FAILED_JOBS_TITLE'); ?></h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th><?php echo Text::_('COM_WOWGALLERY_DASHBOARD_JOB_ID'); ?></th>
                                <th><?php echo Text::_('COM_WOWGALLERY_DASHBOARD_ALBUM'); ?></th>
                                <th><?php echo Text::_('COM_WOWGALLERY_DASHBOARD_FILENAME'); ?></th>
                                <th><?php echo Text::_('COM_WOWGALLERY_DASHBOARD_ERROR'); ?></th>
                                <th><?php echo Text::_('COM_WOWGALLERY_DASHBOARD_DATE'); ?></th>
                                <th class="text-end"><?php echo Text::_('COM_WOWGALLERY_DASHBOARD_ACTIONS'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($failedJobs as $job): ?>
                                <tr>
                                    <td>#<?php echo $job->id; ?></td>
                                    <td><?php echo $this->escape($job->album_title); ?></td>
                                    <td><code><?php echo $this->escape($job->filename); ?></code></td>
                                    <td><span class="text-danger"><?php echo $this->escape($job->error_message); ?></span></td>
                                    <td><?php echo HTMLHelper::_('date', $job->created_at, Text::_('DATE_FORMAT_LC2')); ?></td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="Joomla.request({url:'index.php?option=com_wowgallery&task=albums.retryJob&id=<?php echo $job->id; ?>&<?php echo Joomla\CMS\Session\Session::getFormToken(); ?>=1', onSuccess: function() { location.reload(); }})">
                                            <?php echo Text::_('COM_WOWGALLERY_BTN_RETRY'); ?>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php echo \Joomla\CMS\Layout\LayoutHelper::render('components.wowgallery.modal_guide', [], JPATH_ADMINISTRATOR . '/components/com_wowgallery/layouts'); ?>
