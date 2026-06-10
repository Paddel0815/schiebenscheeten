<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
?>
<div class="px-3">
<p><?php echo Text::_('COM_WOWGALLERY_GUIDE_INTRO'); ?></p>

<h5 class="text-primary mt-4 border-bottom pb-2"><?php echo Text::_('COM_WOWGALLERY_GUIDE_3_METHODS'); ?></h5>
<div class="d-flex flex-column flex-md-row gap-3">
    <div class="flex-fill">
        <div class="p-3 bg-light border rounded h-100">
            <strong><?php echo Text::_('COM_WOWGALLERY_GUIDE_METHOD_1'); ?></strong><br>
            <span class="small text-muted"><?php echo Text::_('COM_WOWGALLERY_GUIDE_METHOD_1_DESC'); ?></span><br>
            <code>{wowgallery 12}</code>
        </div>
    </div>
    <div class="flex-fill">
        <div class="p-3 bg-light border rounded h-100">
            <strong><?php echo Text::_('COM_WOWGALLERY_GUIDE_METHOD_2'); ?></strong><br>
            <span class="small text-muted"><?php echo Text::_('COM_WOWGALLERY_GUIDE_METHOD_2_DESC'); ?></span><br>
            <code>{wowgallery alias=mein-sommerfest}</code>
        </div>
    </div>
    <div class="flex-fill">
        <div class="p-3 bg-light border rounded h-100">
            <strong><?php echo Text::_('COM_WOWGALLERY_GUIDE_METHOD_3'); ?></strong><br>
            <span class="small text-muted"><?php echo Text::_('COM_WOWGALLERY_GUIDE_METHOD_3_DESC'); ?></span><br>
            <code>{wowgallery folder=schuetzenfest/2026}</code>
        </div>
    </div>
</div>

<h5 class="text-primary mt-4 border-bottom pb-2"><?php echo Text::_('COM_WOWGALLERY_GUIDE_CASCADE_TITLE'); ?></h5>
<p class="small text-muted mb-3"><?php echo Text::_('COM_WOWGALLERY_GUIDE_CASCADE_DESC'); ?></p>
<div class="d-flex flex-wrap align-items-center gap-2 mb-4 p-3 bg-light rounded border">
  <span class="badge bg-secondary py-2 px-3 fs-6 fw-normal">Globale Optionen</span>
  <span class="icon-arrow-right text-muted fs-5"></span>
  <span class="badge bg-info text-dark py-2 px-3 fs-6 fw-normal">Album-Einstellungen</span>
  <span class="icon-arrow-right text-muted fs-5"></span>
  <span class="badge bg-success py-2 px-3 fs-6 fw-normal">Shortcode-Override ✓</span>
</div>

<div class="d-flex flex-column flex-lg-row gap-4">
    <div class="flex-grow-1" style="min-width: 0;">
        <h5 class="text-primary border-bottom pb-2"><?php echo Text::_('COM_WOWGALLERY_GUIDE_PARAMS'); ?></h5>
        <p class="small text-muted mb-3"><?php echo Text::_('COM_WOWGALLERY_GUIDE_PARAMS_DESC'); ?></p>

        <div class="accordion" id="wowgalleryGuideAccordion">
            
            <!-- Layout & Raster -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingLayout">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLayout" aria-expanded="true" aria-controls="collapseLayout">
                        <?php echo Text::_('COM_WOWGALLERY_GUIDE_CAT_LAYOUT'); ?>
                    </button>
                </h2>
                <div id="collapseLayout" class="accordion-collapse collapse show" aria-labelledby="headingLayout" data-bs-parent="#wowgalleryGuideAccordion">
                    <div class="accordion-body px-4 py-3">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped mb-0">
                                <tbody class="small">
                                    <tr>
                                        <td class="w-25"><code>layout</code></td>
                                        <td class="w-25"><code>grid</code>, <code>justified</code>, <code>masonry</code>, <code>slider</code></td>
                                        <td class="w-50"><?php echo Text::_('COM_WOWGALLERY_GUIDE_LAYOUT_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>columns</code></td>
                                        <td><code>1</code> bis <code>6</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_COLUMNS_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>columns_tablet</code></td>
                                        <td><code>1</code> bis <code>6</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_COLUMNS_TABLET_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>columns_mobile</code></td>
                                        <td><code>1</code> bis <code>6</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_COLUMNS_MOBILE_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>row_height</code></td>
                                        <td><code>1</code> bis <code>5</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_ROW_HEIGHT_DESC'); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance & Formate -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingPerf">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePerf" aria-expanded="false" aria-controls="collapsePerf">
                        <?php echo Text::_('COM_WOWGALLERY_GUIDE_CAT_PERFORMANCE'); ?>
                    </button>
                </h2>
                <div id="collapsePerf" class="accordion-collapse collapse" aria-labelledby="headingPerf" data-bs-parent="#wowgalleryGuideAccordion">
                    <div class="accordion-body px-4 py-3">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped mb-0">
                                <tbody class="small">
                                    <tr>
                                        <td class="w-25"><code>size</code></td>
                                        <td class="w-25"><code>s</code>, <code>m</code>, <code>l</code>, <code>xl</code></td>
                                        <td class="w-50"><?php echo Text::_('COM_WOWGALLERY_GUIDE_SIZE_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>image_format</code></td>
                                        <td><code>jpg</code>, <code>webp</code>, <code>avif</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_IMAGE_FORMAT_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>quality_jpg</code></td>
                                        <td><code>10</code> - <code>100</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_QUALITY_JPG_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>quality_webp</code></td>
                                        <td><code>10</code> - <code>100</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_QUALITY_WEBP_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>quality_avif</code></td>
                                        <td><code>10</code> - <code>100</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_QUALITY_AVIF_DESC'); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lightbox & Effekte -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingEffects">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEffects" aria-expanded="false" aria-controls="collapseEffects">
                        <?php echo Text::_('COM_WOWGALLERY_GUIDE_CAT_LIGHTBOX'); ?>
                    </button>
                </h2>
                <div id="collapseEffects" class="accordion-collapse collapse" aria-labelledby="headingEffects" data-bs-parent="#wowgalleryGuideAccordion">
                    <div class="accordion-body px-4 py-3">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped mb-0">
                                <tbody class="small">
                                    <tr>
                                        <td class="w-25"><code>lightbox</code></td>
                                        <td class="w-25"><code>1</code> (Ja), <code>0</code> (Nein)</td>
                                        <td class="w-50"><?php echo Text::_('COM_WOWGALLERY_GUIDE_LIGHTBOX_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>lightbox_effect</code></td>
                                        <td><code>zoom</code>, <code>fade</code>, <code>slide</code>, <code>blossom</code>, <code>none</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_LIGHTBOX_EFFECT_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>lightbox_duration</code></td>
                                        <td>z.B. <code>333</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_LIGHTBOX_DURATION_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>hover_effect</code></td>
                                        <td><code>zoom</code>, <code>lift</code>, <code>focus</code>, <code>tilt</code>, <code>iris</code>, <code>flash</code>, <code>none</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_HOVER_EFFECT_DESC'); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ladeverhalten & Sortierung -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingLoading">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLoading" aria-expanded="false" aria-controls="collapseLoading">
                        <?php echo Text::_('COM_WOWGALLERY_GUIDE_CAT_LOADING'); ?>
                    </button>
                </h2>
                <div id="collapseLoading" class="accordion-collapse collapse" aria-labelledby="headingLoading" data-bs-parent="#wowgalleryGuideAccordion">
                    <div class="accordion-body px-4 py-3">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped mb-0">
                                <tbody class="small">
                                    <tr>
                                        <td class="w-25"><code>limit</code></td>
                                        <td class="w-25">z.B. <code>10</code>, <code>0</code> (Alle)</td>
                                        <td class="w-50"><?php echo Text::_('COM_WOWGALLERY_GUIDE_LIMIT_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>step</code></td>
                                        <td>z.B. <code>12</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_STEP_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>pagination</code></td>
                                        <td><code>loadmore</code>, <code>infinite</code>, <code>none</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_PAGINATION_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>order</code></td>
                                        <td><code>ordering</code>, <code>filename</code>, <code>date_taken</code>, <code>random</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_ORDER_DESC'); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Erweiterte Features -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingAdvanced">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdvanced" aria-expanded="false" aria-controls="collapseAdvanced">
                        <?php echo Text::_('COM_WOWGALLERY_GUIDE_CAT_ADVANCED'); ?>
                    </button>
                </h2>
                <div id="collapseAdvanced" class="accordion-collapse collapse" aria-labelledby="headingAdvanced" data-bs-parent="#wowgalleryGuideAccordion">
                    <div class="accordion-body px-4 py-3">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped mb-0">
                                <tbody class="small">
                                    <tr>
                                        <td class="w-25"><code>captions</code></td>
                                        <td class="w-25"><code>hover</code>, <code>below</code>, <code>none</code></td>
                                        <td class="w-50"><?php echo Text::_('COM_WOWGALLERY_GUIDE_CAPTIONS_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>download</code></td>
                                        <td><code>1</code> (Ja), <code>0</code> (Nein)</td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_DOWNLOAD_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>social_share</code></td>
                                        <td><code>1</code> (Ja), <code>0</code> (Nein)</td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_SOCIAL_SHARE_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>watermark</code></td>
                                        <td><code>1</code> (Ja), <code>0</code> (Nein)</td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_WATERMARK_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>keyboard</code></td>
                                        <td><code>1</code> (Ja), <code>0</code> (Nein)</td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_KEYBOARD_DESC'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><code>class</code></td>
                                        <td>z.B. <code>mt-4</code></td>
                                        <td><?php echo Text::_('COM_WOWGALLERY_GUIDE_CLASS_DESC'); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    
    <div style="flex: 0 0 320px;">
        <h5 class="text-primary border-bottom pb-2">Pro-Tips & Hinweise</h5>
        
        <div class="p-3 bg-light border rounded mb-3">
            <strong class="text-primary"><span class="icon-info me-2"></span>Smart Albums</strong><br>
            <span class="small text-muted d-block mt-1"><?php echo Text::_('COM_WOWGALLERY_GUIDE_TIP_SMART'); ?></span>
        </div>
        
        <div class="p-3 bg-light border rounded mb-3">
            <strong class="text-primary"><span class="icon-info me-2"></span>Passwortschutz</strong><br>
            <span class="small text-muted d-block mt-1"><?php echo Text::_('COM_WOWGALLERY_GUIDE_TIP_PASSWORD'); ?></span>
        </div>
        
        <div class="p-3 bg-light border rounded mb-3">
            <strong class="text-warning"><span class="icon-warning me-2"></span>AVIF Format</strong><br>
            <span class="small text-muted d-block mt-1"><?php echo Text::_('COM_WOWGALLERY_GUIDE_TIP_AVIF'); ?></span>
        </div>
    </div>
</div>
</div>
