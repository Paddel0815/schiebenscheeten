<?php

defined('_JEXEC') or die;

$moduleClass = htmlspecialchars((string) $params->get('moduleclass_sfx', ''), ENT_QUOTES, 'UTF-8');
$displayStyle = (string) $params->get('display_style', 'article');
$displayClass = $displayStyle === 'box' ? 'is-box' : 'is-article';
?>
<section class="mod-schiebenscheeten-locks <?php echo $displayClass; ?> <?php echo $moduleClass; ?>">
	<header class="mod-schiebenscheeten-locks__header">
		<div>
			<span>Rottpokal</span>
			<h2>Gesperrte Schützen <?php echo (int) $data['target_year']; ?></h2>
		</div>
		<strong><?php echo (int) $data['total']; ?></strong>
	</header>

	<?php if (!$data['event']) : ?>
		<p class="mod-schiebenscheeten-locks__empty">Es ist kein aktives Jahr freigegeben.</p>
	<?php elseif ($data['total'] === 0) : ?>
		<p class="mod-schiebenscheeten-locks__empty">Für <?php echo (int) $data['target_year']; ?> sind keine Rottpokal-Sperren erfasst.</p>
	<?php else : ?>
		<div class="mod-schiebenscheeten-locks__groups">
			<?php foreach ($data['groups'] as $group) : ?>
				<article class="mod-schiebenscheeten-locks__group">
					<h3>
						<span><?php echo htmlspecialchars((string) $group['title'], ENT_QUOTES, 'UTF-8'); ?></span>
						<em><?php echo count($group['items']); ?></em>
					</h3>

					<?php if (!$group['items']) : ?>
						<p>Keine Sperren</p>
					<?php else : ?>
						<ul>
							<?php foreach ($group['items'] as $item) : ?>
								<li>
									<strong><?php echo htmlspecialchars($item->lastname . ', ' . $item->firstname, ENT_QUOTES, 'UTF-8'); ?></strong>
									<?php if ($data['show_reasons'] && $item->reasons) : ?>
										<span><?php echo htmlspecialchars(implode(' · ', $item->reasons), ENT_QUOTES, 'UTF-8'); ?></span>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
