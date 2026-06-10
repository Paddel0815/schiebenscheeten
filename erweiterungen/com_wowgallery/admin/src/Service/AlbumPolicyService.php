<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

class AlbumPolicyService
{
	/**
	 * Apply policies to album data before saving.
	 * 
	 * @param array $data The raw album data array.
	 * @param bool $isNew True if this is a new album, false if updating.
	 * @return array The processed album data array.
	 */
	public function applyPolicies(array $data, bool $isNew): array
	{
		// 1. Password Hashing
		if (!empty($data['password'])) {
			$info = password_get_info($data['password']);
			if ($info['algo'] === 0) { // 0 usually means password_hash was not used yet (e.g. UNKNOWN)
				$data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
			}
		} elseif (!$isNew) {
			unset($data['password']); // Empty means "do not change" for existing albums
		}

		// 2. Smart Filter Validation
		if (!empty($data['smart_filter'])) {
			$filterDecoded = json_decode($data['smart_filter'], true);
			if (json_last_error() === JSON_ERROR_NONE && is_array($filterDecoded)) {
				$sanitizedFilter = [];
				$allowedFields = ['tags', 'date', 'title', 'filename', 'ordering'];
				$allowedOperators = ['=', '!=', 'LIKE', 'IN', '>', '<', '>=', '<='];
				
				foreach ($filterDecoded as $rule) {
					if (is_array($rule) && isset($rule['field'], $rule['operator'])) {
						if (in_array($rule['field'], $allowedFields, true) && in_array(strtoupper($rule['operator']), $allowedOperators, true)) {
							$sanitizedFilter[] = [
								'field' => $rule['field'],
								'operator' => strtoupper($rule['operator']),
								'value' => $rule['value'] ?? ''
							];
						}
					}
				}
				$data['smart_filter'] = empty($sanitizedFilter) ? null : json_encode($sanitizedFilter);
			} else {
				$data['smart_filter'] = null;
			}
		}

		return $data;
	}
}
