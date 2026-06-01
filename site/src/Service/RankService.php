<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Service;

defined('_JEXEC') or die;

class RankService
{
	public static function getRankLabel(object $participant, ?object $event = null): string
	{
		$status = $participant->status_code ?? 'B';
		$rank = $participant->officer_rank_title ?? null;
		$isFormer = !empty($participant->is_former_officer);

		$badges = [];

		if ($event) {
			$pid = (int) ($participant->participant_id ?? $participant->id ?? 0);
			if ($pid > 0) {
				if ((int) ($event->ensign_participant_id ?? 0) === $pid) {
					$badges[] = 'Fähnrich';
				}
				if ((int) ($event->tambour_participant_id ?? 0) === $pid) {
					$badges[] = 'Tambourmajor';
				}
				if ((int) ($event->magistrat_direktor_id ?? 0) === $pid) {
					$badges[] = 'Gemeindedirektor (Magistrat)';
				}
				if ((int) ($event->magistrat_buergermeister_id ?? 0) === $pid) {
					$badges[] = 'Bürgermeister (Magistrat)';
				}
				if ((int) ($event->magistrat_stelv_buergermeister_id ?? 0) === $pid) {
					$badges[] = 'Stelv. Bürgermeister (Magistrat)';
				}
				if ((int) ($event->magistrat_magistrat_id ?? 0) === $pid) {
					$badges[] = 'Magistrat';
				}
			}
		}

		if (empty($badges)) {
			if ($status === 'O') {
				$badges[] = $rank ?: 'Offizier';
			} elseif ($status === 'K') {
				$badges[] = 'Korporal';
			} else {
				$badges[] = 'Bürgerschütze';
			}
		}

		if ($isFormer && $status !== 'O') {
			$badges[] = 'ehem. Offizier';
		}

		return implode(' / ', $badges);
	}
}
