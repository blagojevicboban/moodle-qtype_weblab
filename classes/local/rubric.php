<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace qtype_weblab\local;

/**
 * The rubric of a WebLab question: criteria with points that the teacher ticks while grading a visual exercise by hand.
 * It is the "rubric" key of the configuration: a list of {"text": "...", "points": 2}.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class rubric {
    /** @var int Most criteria of a rubric. */
    public const MAX_CRITERIA = 12;

    /** @var int Longest text of a criterion. */
    public const MAX_TEXT = 200;

    /** @var int Largest points of a criterion. */
    public const MAX_POINTS = 100;

    /**
     * What is wrong with a rubric.
     *
     * @param mixed $rubric the "rubric" value of the configuration
     * @return string|null the language string key, null when it is valid or missing
     */
    public static function error($rubric): ?string {
        if ($rubric === null || $rubric === []) {
            return null;
        }
        if (!is_array($rubric) || !array_is_list($rubric) || count($rubric) > self::MAX_CRITERIA) {
            return 'error_rubric';
        }
        foreach ($rubric as $criterion) {
            if (
                !is_array($criterion) || !is_string($criterion['text'] ?? null)
                    || trim($criterion['text']) === '' || mb_strlen($criterion['text']) > self::MAX_TEXT
            ) {
                return 'error_rubric_text';
            }
            $points = $criterion['points'] ?? null;
            if (!is_int($points) && !is_float($points) || $points <= 0 || $points > self::MAX_POINTS) {
                return 'error_rubric_points';
            }
        }
        return null;
    }

    /**
     * The criteria of a configuration, without anything that is not valid.
     *
     * @param array $config the configuration of the question
     * @return array[] each ['text' => string, 'points' => float]
     */
    public static function criteria(array $config): array {
        $rubric = $config['rubric'] ?? [];
        if (self::error($rubric) !== null) {
            return [];
        }
        return array_map(
            fn($c) => ['text' => trim($c['text']), 'points' => (float) $c['points']],
            array_values((array) $rubric)
        );
    }

    /**
     * The mark that follows from the ticked criteria.
     *
     * @param array[] $criteria from criteria()
     * @param int[] $ticked indexes of the ticked criteria
     * @param float $maxmark the mark of the question
     * @return float
     */
    public static function mark(array $criteria, array $ticked, float $maxmark): float {
        $total = array_sum(array_column($criteria, 'points'));
        if ($total <= 0) {
            return 0.0;
        }
        $got = 0.0;
        foreach (array_unique($ticked) as $index) {
            $got += $criteria[$index]['points'] ?? 0;
        }
        return round($maxmark * $got / $total, 2);
    }

    /**
     * Mustache context of a list of criteria.
     *
     * @param array[] $criteria from criteria()
     * @return array
     */
    public static function context(array $criteria): array {
        $total = array_sum(array_column($criteria, 'points'));
        $items = [];
        foreach ($criteria as $i => $criterion) {
            $items[] = ['index' => $i, 'number' => $i + 1, 'text' => $criterion['text'],
                'points' => format_float($criterion['points'], -1)];
        }
        return ['criteria' => $items, 'total' => format_float($total, -1), 'hascriteria' => (bool) $items];
    }
}
