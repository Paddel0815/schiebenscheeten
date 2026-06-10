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
use Joomla\CMS\Router\Route;

/**
 * @var   array   $displayData
 */
$albums    = $displayData['albums'] ?? [];
$titleText = $displayData['titleText'] ?? '';
$error     = $displayData['error'] ?? '';

$columns       = (int) $displayData['params']->get('columns', 3);
$columnsTablet = (int) $displayData['params']->get('columns_tablet', 2);
$columnsMobile = (int) $displayData['params']->get('columns_mobile', 1);

$moduleId = 'wowgallery-albums-mod-' . uniqid();
?>
<div class="wowgallery-albums-module" id="<?php echo $moduleId; ?>" style="--wow-cols: <?php echo $columns; ?>; --wow-cols-tablet: <?php echo $columnsTablet; ?>; --wow-cols-mobile: <?php echo $columnsMobile; ?>;">
	
	<?php if ($titleText !== '') : ?>
		<h3 class="wowgallery-module-title"><?php echo htmlspecialchars($titleText, ENT_QUOTES, 'UTF-8'); ?></h3>
	<?php endif; ?>

	<?php if ($error !== '') : ?>
		<div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
	<?php endif; ?>

	<!-- The Main Albums Grid -->
	<div class="wowgallery-albums-grid" id="<?php echo $moduleId; ?>-grid">
		<?php foreach ($albums as $album) : ?>
			<div class="wowgallery-album-card" data-album-id="<?php echo (int) $album->id; ?>" tabindex="0" role="button">
				<div class="wowgallery-album-cover">
					<?php if (!empty($album->resolved_cover_url)) : ?>
						<img src="<?php echo htmlspecialchars($album->resolved_cover_url, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($album->title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
					<?php else : ?>
						<div class="wowgallery-album-cover-placeholder" aria-label="<?php echo Text::_('MOD_WOWGALLERY_ALBUMS_NO_COVER'); ?>">
							<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
						</div>
					<?php endif; ?>
					
					<?php if (!empty($album->password)) : ?>
						<div class="wowgallery-album-locked-icon">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
						</div>
					<?php endif; ?>
				</div>
				<div class="wowgallery-album-info">
					<h4 class="wowgallery-album-title"><?php echo htmlspecialchars($album->title, ENT_QUOTES, 'UTF-8'); ?></h4>
					<?php if (!empty($album->description)) : ?>
						<p class="wowgallery-album-desc"><?php echo htmlspecialchars($album->description, ENT_QUOTES, 'UTF-8'); ?></p>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<!-- The Drill-Down Container -->
	<div class="wowgallery-album-drilldown" id="<?php echo $moduleId; ?>-drilldown" style="display: none;">
		<div class="wowgallery-drilldown-header">
			<button type="button" class="wowgallery-btn wowgallery-btn-back" id="<?php echo $moduleId; ?>-back-btn">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
				<?php echo Text::_('MOD_WOWGALLERY_ALBUMS_BACK'); ?>
			</button>
		</div>
		<div id="<?php echo $moduleId; ?>-content" class="wowgallery-drilldown-content">
			<!-- Ajax Content injects here -->
		</div>
	</div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
	const modContainer = document.getElementById('<?php echo $moduleId; ?>');
	const grid = document.getElementById('<?php echo $moduleId; ?>-grid');
	const drilldown = document.getElementById('<?php echo $moduleId; ?>-drilldown');
	const content = document.getElementById('<?php echo $moduleId; ?>-content');
	const backBtn = document.getElementById('<?php echo $moduleId; ?>-back-btn');
	const csrfToken = '<?php echo HTMLHelper::_('form.token'); ?>'.match(/name="([^"]+)"/)[1];

	function showLoader() {
		content.innerHTML = '<div class="wowgallery-loader"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></div>';
		grid.style.display = 'none';
		drilldown.style.display = 'block';
	}

	function loadAlbum(albumId, pushState = true) {
		showLoader();

		if (pushState) {
			const url = new URL(window.location.href);
			url.searchParams.set('album', albumId);
			history.pushState({ albumId: albumId, moduleId: '<?php echo $moduleId; ?>' }, '', url.toString());
		}

		const formData = new FormData();
		formData.append(csrfToken, '1');
		formData.append('albumId', albumId);

		fetch('<?php echo Route::_('index.php?option=com_ajax&module=wowgallery_albums&method=renderAlbum&format=json'); ?>', {
			method: 'POST',
			body: formData
		})
		.then(res => res.json())
		.then(data => {
			if (!data.success) {
				content.innerHTML = '<div class="alert alert-danger">' + (data.message || data.error || '<?php echo addslashes(Text::_("MOD_WOWGALLERY_ALBUMS_UNKNOWN_ERROR")); ?>') + '</div>';
				return;
			}

			if (data.data && data.data.requiresPassword) {
				// Render simple password form
				content.innerHTML = `
					<div class="wowgallery-password-protected">
						<div class="wowgallery-password-box">
							<h3><?php echo Text::_('COM_WOWGALLERY_PASSWORD_REQUIRED_TITLE'); ?></h3>
							<p><?php echo Text::_('COM_WOWGALLERY_PASSWORD_REQUIRED_DESC'); ?></p>
							<form id="${moduleId}-password-form" class="wowgallery-password-form">
								<div class="wowgallery-password-input-group">
									<input type="password" name="album_password" required autofocus>
									<button type="submit" class="wowgallery-btn wowgallery-btn-primary"><?php echo Text::_('COM_WOWGALLERY_PASSWORD_SUBMIT'); ?></button>
								</div>
								<div id="${moduleId}-password-error" class="alert alert-danger" style="display:none; margin-top:10px;"></div>
								<input type="hidden" name="id" value="${data.data.albumId}">
								<input type="hidden" name="${csrfToken}" value="1">
							</form>
						</div>
					</div>
				`;

				document.getElementById(`${moduleId}-password-form`).addEventListener('submit', function(e) {
					e.preventDefault();
					const form = this;
					const pwdFormData = new FormData(form);
					const errDiv = document.getElementById(`${moduleId}-password-error`);
					
					fetch('<?php echo Route::_('index.php?option=com_wowgallery&task=album.checkPassword&format=json'); ?>', {
						method: 'POST',
						body: pwdFormData
					})
					.then(r => r.json())
					.then(pwdData => {
						if (pwdData.success) {
							// Password correct, reload album
							loadAlbum(data.data.albumId, false);
						} else {
							errDiv.textContent = pwdData.error || '<?php echo addslashes(Text::_("MOD_WOWGALLERY_ALBUMS_INCORRECT_PASSWORD")); ?>';
							errDiv.style.display = 'block';
						}
					})
					.catch(err => {
						errDiv.textContent = '<?php echo addslashes(Text::_("MOD_WOWGALLERY_ALBUMS_NETWORK_ERROR")); ?>';
						errDiv.style.display = 'block';
					});
				});

			} else if (data.data && data.data.html) {
				content.innerHTML = data.data.html; // com_ajax wraps response in 'data' key
				// Execute any scripts in the HTML (like PhotoSwipe init)
				const scripts = content.querySelectorAll('script');
				scripts.forEach(script => {
					const newScript = document.createElement('script');
					if (script.src) newScript.src = script.src;
					else newScript.textContent = script.textContent;
					document.body.appendChild(newScript);
					document.body.removeChild(newScript);
				});
			} else {
				content.innerHTML = '<div class="alert alert-danger"><?php echo addslashes(Text::_("MOD_WOWGALLERY_ALBUMS_INVALID_RESPONSE")); ?></div>';
			}
		})
		.catch(err => {
			content.innerHTML = '<div class="alert alert-danger"><?php echo addslashes(Text::_("MOD_WOWGALLERY_ALBUMS_NETWORK_ERROR")); ?></div>';
		});
	}

	function closeAlbum() {
		drilldown.style.display = 'none';
		content.innerHTML = '';
		grid.style.display = 'grid'; // Reverts to CSS grid
	}

	// Click on album cards
	const cards = modContainer.querySelectorAll('.wowgallery-album-card');
	cards.forEach(card => {
		card.addEventListener('click', function() {
			const albumId = this.getAttribute('data-album-id');
			loadAlbum(albumId);
		});
		card.addEventListener('keydown', function(e) {
			if (e.key === 'Enter') {
				const albumId = this.getAttribute('data-album-id');
				loadAlbum(albumId);
			}
		});
	});

	// Click on back button
	backBtn.addEventListener('click', function() {
		const url = new URL(window.location.href);
		url.searchParams.delete('album');
		history.pushState(null, '', url.toString());
		closeAlbum();
	});

	// Handle browser back/forward buttons
	window.addEventListener('popstate', function(e) {
		if (e.state && e.state.albumId && e.state.moduleId === '<?php echo $moduleId; ?>') {
			loadAlbum(e.state.albumId, false);
		} else {
			closeAlbum();
		}
	});

	// Check if URL has ?album= on initial load
	const initialUrl = new URL(window.location.href);
	const initialAlbum = initialUrl.searchParams.get('album');
	if (initialAlbum) {
		loadAlbum(initialAlbum, false);
	}
});
</script>

<style>
.wowgallery-albums-grid {
	display: grid;
	grid-template-columns: repeat(var(--wow-cols), 1fr);
	gap: 20px;
}
@media (max-width: 991px) {
	.wowgallery-albums-grid { grid-template-columns: repeat(var(--wow-cols-tablet), 1fr); }
}
@media (max-width: 575px) {
	.wowgallery-albums-grid { grid-template-columns: repeat(var(--wow-cols-mobile), 1fr); }
}

.wowgallery-album-card {
	cursor: pointer;
	border: 1px solid #eee;
	border-radius: 8px;
	overflow: hidden;
	transition: transform 0.2s, box-shadow 0.2s;
	background: #fff;
	display: flex;
	flex-direction: column;
}
.wowgallery-album-card:hover, .wowgallery-album-card:focus {
	transform: translateY(-4px);
	box-shadow: 0 10px 20px rgba(0,0,0,0.1);
	outline: none;
}
.wowgallery-album-cover {
	aspect-ratio: 4/3;
	position: relative;
	background: #f8f9fa;
	display: flex;
	align-items: center;
	justify-content: center;
}
.wowgallery-album-cover img {
	width: 100%;
	height: 100%;
	object-fit: cover;
}
.wowgallery-album-cover-placeholder {
	color: #ccc;
}
.wowgallery-album-locked-icon {
	position: absolute;
	top: 10px;
	right: 10px;
	background: rgba(0,0,0,0.6);
	color: #fff;
	border-radius: 50%;
	width: 36px;
	height: 36px;
	display: flex;
	align-items: center;
	justify-content: center;
}
.wowgallery-album-info {
	padding: 15px;
	text-align: center;
}
.wowgallery-album-title {
	margin: 0 0 5px 0;
	font-size: 1.1rem;
	font-weight: 600;
}
.wowgallery-album-desc {
	margin: 0;
	font-size: 0.9rem;
	color: #666;
}
.wowgallery-drilldown-header {
	margin-bottom: 20px;
}
.wowgallery-loader {
	text-align: center;
	padding: 50px 0;
	color: #007bff;
	animation: wow-spin 1s linear infinite;
}
@keyframes wow-spin { 100% { transform: rotate(360deg); } }
</style>
