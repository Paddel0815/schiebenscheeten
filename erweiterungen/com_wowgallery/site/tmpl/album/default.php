<?php
\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use ITServiceHarpstedt\Component\WowGallery\Site\Service\RenderService;
use ITServiceHarpstedt\Component\WowGallery\Site\Service\SettingsResolver;

$wa = Factory::getApplication()->getDocument()->getWebAssetManager();
$wa->registerStyle('com_wowgallery.frontend', 'media/com_wowgallery/css/wowgallery.css', [], [], ['hash' => true]);
$wa->useStyle('com_wowgallery.frontend');

$wa->registerScript('com_wowgallery.frontend', 'media/com_wowgallery/js/wowgallery.js', [], ['defer' => true], ['hash' => true]);
$wa->useScript('com_wowgallery.frontend');

$wa->registerScript('com_wowgallery.filter', 'media/com_wowgallery/js/wowgallery-filter.js', [], ['defer' => true], ['hash' => true]);
$wa->useScript('com_wowgallery.filter');

if (empty($this->item)) {
    echo '<div class="alert alert-warning">' . Text::_('COM_WOWGALLERY_ALBUM_NOT_FOUND') . '</div>';
    return;
}

$app = Factory::getApplication();
$menuParams = $app->getParams();

echo '<div class="item-page wowgallery-album-view">';

// Album Header (Template-kompatibel für Astroid, Helix etc.)
echo '<div class="page-header">';

// 1. Hauptüberschrift (Album Titel oder Menü-Titel)
$pageHeading = $menuParams->get('show_page_heading', 0) ? $menuParams->get('page_heading') : $this->item->title;
if (!empty($pageHeading)) {
    echo '<h1 class="page-title">' . $pageHeading . '</h1>';
}

// 2. Weitere Überschrift (Sub-Title)
if (!empty($this->item->sub_title)) {
    echo '<p class="lead subtitle text-muted mt-2">' . $this->item->sub_title . '</p>';
}

echo '</div>'; // End page-header

// 3. Beschreibungstext (Lead)
if (!empty($this->item->description)) {
    echo '<div class="album-description lead mb-4">';
    /**
     * SICHERHEITSHINWEIS: $this->item->description enthält HTML, das durch
     * Joomlas safehtml-Filter beim Speichern bereinigt wurde (XSS-Schutz).
     * Diesen Wert NIEMALS ungefiltert in JSON, JS-Strings, Attribute oder
     * JSON-LD einbetten — dafür strip_tags() + htmlspecialchars() verwenden.
     *
     * @see RenderService::generateJsonLd() für korrektes Escaping-Beispiel
     */
    echo $this->item->description;
    echo '</div>';
}

try {
    // 1. Resolve settings (combine global, album, and menu item params)
    $resolverParams = $menuParams->toArray();
    $settings = SettingsResolver::resolve($this->item, $resolverParams);

    // 2. Fetch images for this album
    // The view should theoretically get the model, but since we are in a layout, we can do this:
    echo '<input type="hidden" name="return" value="' . urlencode(base64_encode(Uri::getInstance()->toString())) . '">';
    $model = \Joomla\CMS\MVC\Model\BaseDatabaseModel::getInstance('Album', 'ITServiceHarpstedt\\Component\\WowGallery\\Site\\Model\\');
    if ($model) {
        $images = $model->getImages($this->item, $settings);
    } else {
        $images = [];
    }

    // 3. Render the gallery
    echo RenderService::render($images, $settings, $this->item);

} catch (\Exception $e) {
    echo '<div class="alert alert-danger">' . Text::sprintf('COM_WOWGALLERY_ERROR_LOADING', $this->escape($e->getMessage())) . '</div>';
}

echo '</div>';

// Simple JS polling: if there's any generating placeholder, reload the page after 5 seconds
echo "<script>
document.addEventListener('DOMContentLoaded', function() {
    var pendingImages = document.querySelectorAll('img[src*=\"generating_placeholder.png\"]');
    if (pendingImages.length > 0) {
        setTimeout(function() {
            window.location.reload();
        }, 5000);
    }
});
</script>";
