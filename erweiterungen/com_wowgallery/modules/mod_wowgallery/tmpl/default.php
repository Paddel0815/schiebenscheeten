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

/**
 * @var   array   $displayData
 */
$galleryHtml = $displayData['galleryHtml'] ?? '';
$titleText   = $displayData['titleText'] ?? '';
?>
<?php if ($titleText !== '') : ?>
	<h3 class="wowgallery-module-title"><?php echo htmlspecialchars($titleText, ENT_QUOTES, 'UTF-8'); ?></h3>
<?php endif; ?>

<?php if (!empty($displayData['passwordRequired'])) : ?>
	<?php
		$album = $displayData['album'];
		$returnUrl = urlencode(base64_encode(\Joomla\CMS\Uri\Uri::getInstance()->toString()));
	?>
	<div class="wowgallery-password-protected">
		<div class="wowgallery-password-box">
			<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
				<rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
				<path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
			</svg>
			<h3><?php echo \Joomla\CMS\Language\Text::_('COM_WOWGALLERY_PASSWORD_REQUIRED_TITLE'); ?></h3>
			<p><?php echo \Joomla\CMS\Language\Text::_('COM_WOWGALLERY_PASSWORD_REQUIRED_DESC'); ?></p>
			
			<form action="<?php echo \Joomla\CMS\Router\Route::_('index.php?option=com_wowgallery&task=album.checkPassword'); ?>" method="post" class="wowgallery-password-form">
				<div class="wowgallery-password-input-group">
					<input type="password" name="password" placeholder="<?php echo \Joomla\CMS\Language\Text::_('COM_WOWGALLERY_PASSWORD_PLACEHOLDER'); ?>" required autofocus>
					<button type="submit" class="wowgallery-btn wowgallery-btn-primary">
						<?php echo \Joomla\CMS\Language\Text::_('COM_WOWGALLERY_PASSWORD_SUBMIT'); ?>
					</button>
				</div>
				<input type="hidden" name="id" value="<?php echo (int) $album->id; ?>">
				<input type="hidden" name="return" value="<?php echo $returnUrl; ?>">
				<?php echo \Joomla\CMS\HTML\HTMLHelper::_('form.token'); ?>
			</form>
		</div>
	</div>
<?php else : ?>
	<?php echo $galleryHtml; ?>
<?php endif; ?>
