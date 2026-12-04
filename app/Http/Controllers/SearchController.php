<?php

namespace App\Http\Controllers;

use App\Models\Entries;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /** Entries shown per page in each section (2 rows of 4). */
    private const PER_PAGE = 8;

    /**
     * Searchable categories: key => [type_id, EN label, AR label, ['title' => [...], 'tags' => [...], 'text' => [...]]].
     * Titles match the term as a whole word; tags match anywhere; text columns need the exact term with a space before and after.
     * Results are ranked: title match, then tag match, then text match, then id DESC.
     */
    private const CATEGORIES = [
        'events' => [1, 'Events', 'الفعاليات', ['title' => ['event_title', 'event_title_arabic'], 'tags' => [], 'text' => ['event_text', 'event_text_arabic']]],
        'programs' => [2, 'Programs', 'البرامج', ['title' => ['program_title', 'program_title_arabic'], 'tags' => [], 'text' => ['program_text', 'program_text_arabic']]],
        'projects' => [3, 'Supported Projects', 'المشاريع المدعومة', ['title' => ['project_title', 'project_title_arabic'], 'tags' => [], 'text' => ['project_text', 'project_text_arabic']]],
        'grantees' => [4, 'Grantees', 'المستفيدون', ['title' => ['grantee_name', 'grantee_name_arabic'], 'tags' => [], 'text' => ['grantee_text', 'grantee_text_arabic']]],
        'jurors' => [5, 'Jurors', 'لجان التحكيم', ['title' => ['jury_name', 'jury_name_arabic'], 'tags' => [], 'text' => ['jury_text', 'jury_text_arabic']]],
        'resources' => [6, 'Resources', 'المصادر', ['title' => ['resource_title', 'resource_title_arabic'], 'tags' => ['resource_tags', 'resource_tags_arabic'], 'text' => ['resource_text', 'resource_text_arabic']]],
        'news' => [7, 'News', 'الأخبار', ['title' => ['news_title', 'news_title_arabic'], 'tags' => ['news_tags', 'news_tags_arabic'], 'text' => ['news_text', 'news_text_arabic'], 'sections' => true]],
        'externals' => [8, 'External Links', 'روابط خارجية', ['title' => ['external_title', 'external_title_arabic'], 'tags' => [], 'text' => []]],
        'team' => [9, 'Team', 'الفريق', ['title' => ['team_name', 'team_name_arabic'], 'tags' => [], 'text' => ['team_position', 'team_position_arabic', 'team_text', 'team_text_arabic']]],
        'board' => [10, 'Board', 'مجلس الإدارة', ['title' => ['board_name', 'board_name_arabic'], 'tags' => [], 'text' => ['board_position', 'board_position_arabic', 'board_text', 'board_text_arabic']]],
    ];

    /**
     * AJAX: load one page of one section using offset/limit (POST /get/search).
     */
    public function getSearchSection(Request $request)
    {
        $key = (string) $request->input('section');
        $term = trim((string) $request->input('term'));
        $page = max(1, (int) $request->input('page', 1));

        if (!isset(self::CATEGORIES[$key]) || $term === '') {
            return response('', 422);
        }

        [$typeId, $label, $labelAr, $columns] = self::CATEGORIES[$key];

        $limit = self::PER_PAGE;
        $offset = ($page - 1) * $limit;

        $query = $this->searchQuery($typeId, $columns, $term);
        $entries = $this->applyRanking($query, $typeId, $columns, $term)->skip($offset)->take($limit)->get();

        return $this->renderCards($entries, $typeId);
    }

    /** LIKE pattern: term anywhere (used for titles). */
    private function likePattern(string $term): string
    {
        return '%' . addcslashes($term, '%_\\') . '%';
    }

    /** LIKE pattern for text: exact term with a space before and after. */
    private function textPattern(string $term): string
    {
        return '% ' . addcslashes($term, '%_\\') . ' %';
    }

    /**
     * Whole-word title match: the title equals the term, or the term appears as a
     * separate word (start, end or middle). "Rima" matches "Rima Ali" but not "Karima".
     */
    private function titleCondition(int $typeId, array $columns, string $term): array
    {
        $esc = addcslashes($term, '%_\\');
        $patterns = [$esc, $esc . ' %', '% ' . $esc, '% ' . $esc . ' %'];

        $parts = [];
        $bindings = [];
        foreach ($columns as $c) {
            foreach ($patterns as $p) {
                $parts[] = "`$c` LIKE ?";
                $bindings[] = $p;
            }
        }

        // Typo-tolerant matches ("ronldo" -> "Ronaldo").
        $fuzzyIds = $this->fuzzyTitleIds($typeId, $columns, $term);
        if (!empty($fuzzyIds)) {
            $parts[] = '`id` IN (' . implode(',', array_fill(0, count($fuzzyIds), '?')) . ')';
            $bindings = array_merge($bindings, $fuzzyIds);
        }

        return ['(' . implode(' OR ', $parts) . ')', $bindings];
    }

    /** Cache of fuzzy title ids per type/term for the current request. */
    private array $fuzzyCache = [];

    /**
     * Ids of entries whose title contains, for every word of the term, a word
     * starting with the same letter and within a small edit distance (none under 6 letters, 1 typo for 6 letters, 2 for longer words).
     */
    private function fuzzyTitleIds(int $typeId, array $columns, string $term): array
    {
        $cacheKey = $typeId . '|' . $term;
        if (isset($this->fuzzyCache[$cacheKey])) {
            return $this->fuzzyCache[$cacheKey];
        }

        $termWords = $this->words($term);
        if (empty($termWords) || empty($columns)) {
            return $this->fuzzyCache[$cacheKey] = [];
        }

        $rows = Entries::where('type_id', $typeId)
            ->where('published', 1)
            ->whereNull('deleted_at')
            ->get(array_merge(['id'], $columns));

        $ids = [];
        foreach ($rows as $row) {
            $titleWords = [];
            foreach ($columns as $c) {
                $titleWords = array_merge($titleWords, $this->words((string) $row->$c));
            }
            if (empty($titleWords)) {
                continue;
            }

            $allMatch = true;
            foreach ($termWords as $tw) {
                $len = mb_strlen($tw);
                $maxDist = $len >= 7 ? 2 : ($len >= 6 ? 1 : 0);
                $found = false;
                foreach ($titleWords as $w) {
                    if (mb_substr($w, 0, 1) === mb_substr($tw, 0, 1) && abs(mb_strlen($w) - $len) <= $maxDist && $this->mbLevenshtein($tw, $w) <= $maxDist) {
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    $allMatch = false;
                    break;
                }
            }

            if ($allMatch) {
                $ids[] = (int) $row->id;
            }
        }

        return $this->fuzzyCache[$cacheKey] = $ids;
    }

    /** Lowercased words (letters/digits, any script). */
    private function words(string $s): array
    {
        $s = mb_strtolower(strip_tags($s));

        return preg_split('/[^\p{L}\p{N}]+/u', $s, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    }

    /** Multibyte-safe Levenshtein distance. */
    private function mbLevenshtein(string $a, string $b): int
    {
        $a = preg_split('//u', $a, -1, PREG_SPLIT_NO_EMPTY);
        $b = preg_split('//u', $b, -1, PREG_SPLIT_NO_EMPTY);
        $prev = range(0, count($b));

        foreach ($a as $i => $ca) {
            $cur = [$i + 1];
            foreach ($b as $j => $cb) {
                $cur[$j + 1] = min($prev[$j + 1] + 1, $cur[$j] + 1, $prev[$j] + ($ca === $cb ? 0 : 1));
            }
            $prev = $cur;
        }

        return $prev[count($b)];
    }

    /** SQL "(col1 <op> ? OR col2 <op> ? ...)" with its bindings. */
    private function orCondition(array $columns, string $op, string $value): array
    {
        $sql = implode(' OR ', array_map(fn ($c) => "`$c` $op ?", $columns));

        return ['(' . $sql . ')', array_fill(0, count($columns), $value)];
    }

    private function searchQuery(int $typeId, array $columns, string $term)
    {
        $like = $this->likePattern($term);

        return Entries::where('type_id', $typeId)
            ->where('published', 1)
            ->whereNull('deleted_at')
            ->where(function ($q) use ($typeId, $columns, $like, $term) {
                [$titleSql, $titleBind] = $this->titleCondition($typeId, $columns['title'], $term);
                $q->orWhereRaw($titleSql, $titleBind);
                foreach ($columns['tags'] as $column) {
                    $q->orWhere($column, 'like', $like);
                }
                $textLike = $this->textPattern($term);
                foreach ($columns['text'] as $column) {
                    $q->orWhere($column, 'like', $textLike);
                }
                if (!empty($columns['sections'])) {
                    [$secSql, $secBind] = $this->sectionsCondition($term);
                    $q->orWhereRaw($secSql, $secBind);
                }
            });
    }

    /**
     * Column tables of entry sections, with their title and text columns.
     * Each is linked to section_columns via section_column_id, except timeline
     * percentages, which go through column_timelines.
     */
    private const SECTION_TABLES = [
        'column_generals' => ['title' => ['title', 'title_arabic'], 'text' => ['text', 'text_arabic']],
        'column_accordions' => ['title' => ['title', 'title_arabic'], 'text' => ['text', 'text_arabic']],
        'column_countdowns' => ['title' => ['title', 'title_arabic'], 'text' => []],
        'column_expand_texts' => ['title' => [], 'text' => ['text', 'text_arabic']],
        'column_patterns' => ['title' => [], 'text' => ['text', 'text_arabic']],
        'column_timeline_percentages' => ['title' => [], 'text' => ['text', 'text_arabic']],
    ];

    /**
     * EXISTS condition: the entry has a (non-deleted) section with a column item
     * whose title or text matches the term as a whole word.
     */
    private function sectionsCondition(string $term): array
    {
        $esc = addcslashes($term, '%_\\');
        $titlePatterns = [$esc, $esc . ' %', '% ' . $esc, '% ' . $esc . ' %'];
        // Section texts are HTML ("<p>word", "word.</p>"), so match the term as a whole
        // word bounded by any non-letter/digit character instead of requiring spaces.
        $textRegex = '(^|[^\\p{L}\\p{N}])' . preg_quote($term) . '([^\\p{L}\\p{N}]|$)';

        $items = [];
        $bindings = [];
        foreach (self::SECTION_TABLES as $table => $cols) {
            $parts = [];
            foreach ($cols['title'] as $c) {
                foreach ($titlePatterns as $p) {
                    $parts[] = "ci.`$c` LIKE ?";
                    $bindings[] = $p;
                }
            }
            foreach ($cols['text'] as $c) {
                $parts[] = "ci.`$c` REGEXP ?";
                $bindings[] = $textRegex;
            }

            if ($table === 'column_timeline_percentages') {
                $items[] = "EXISTS (SELECT 1 FROM `column_timeline_percentages` ci"
                    . " JOIN `column_timelines` tl ON tl.`id` = ci.`timeline_id` AND tl.`deleted_at` IS NULL"
                    . " WHERE tl.`section_column_id` = sc.`id` AND ci.`deleted_at` IS NULL AND (" . implode(' OR ', $parts) . "))";
            } else {
                $items[] = "EXISTS (SELECT 1 FROM `$table` ci"
                    . " WHERE ci.`section_column_id` = sc.`id` AND ci.`deleted_at` IS NULL AND (" . implode(' OR ', $parts) . "))";
            }
        }

        $sql = "EXISTS (SELECT 1 FROM `page_sections` ps"
            . " JOIN `sections` s ON s.`id` = ps.`section_id` AND s.`deleted_at` IS NULL"
            . " JOIN `section_columns` sc ON sc.`section_id` = s.`id` AND sc.`deleted_at` IS NULL"
            . " WHERE ps.`entry_id` = `entries`.`id` AND ps.`deleted_at` IS NULL"
            . " AND (" . implode(' OR ', $items) . "))";

        return [$sql, $bindings];
    }

    /** Order: title match, then tag match, then text match; newest first within each group. */
    private function applyRanking($query, int $typeId, array $columns, string $term)
    {
        [$titleSql, $bindings] = $this->titleCondition($typeId, $columns['title'], $term);
        $sql = "CASE WHEN $titleSql THEN 0";

        if (!empty($columns['tags'])) {
            [$tagSql, $tagBind] = $this->orCondition($columns['tags'], 'LIKE', $this->likePattern($term));
            $sql .= " WHEN $tagSql THEN 1";
            $bindings = array_merge($bindings, $tagBind);
        }

        return $query->orderByRaw($sql . ' ELSE 2 END', $bindings)->orderByDesc('id');
    }

    public function search(Request $request, string $term = '')
    {
        $term = trim(urldecode($term));
        $isEn = app()->getLocale() == 'en';

        $sections = [];
        $totalResults = 0;

        foreach (self::CATEGORIES as $key => [$typeId, $label, $labelAr, $columns]) {
            if ($term === '') {
                continue;
            }

            $query = $this->searchQuery($typeId, $columns, $term);
            $total = (clone $query)->count();
            if ($total == 0) {
                continue;
            }

            // First page only; further pages are loaded by AJAX (offset/limit).
            $entries = $this->applyRanking($query, $typeId, $columns, $term)->take(self::PER_PAGE)->get();
            $totalResults += $total;

            $sections[$key] = [
                'title' => $isEn ? $label : $labelAr,
                'total' => $total,
                'pages' => (int) ceil($total / self::PER_PAGE),
                'cards' => $this->renderCards($entries, $typeId),
            ];
        }

        return view('frontend.search', [
            'term' => $term,
            'sections' => $sections,
            'totalResults' => $totalResults,
            'headerBgCode' => '#F5F8F4',
            'footerBgCode' => '#F5F8F4',
            'menuBgCode' => '#D2F8FE',
            'footer' => getFooter(),
        ]);
    }

    /**
     * Render entry cards with the same component used on the /projects page.
     */
    private function renderCards($entries, int $typeId): string
    {
        $html = '';

        foreach ($entries as $entry) {
            $image_path = !empty($entry->image)
                ? asset('storage/' . $entry->image)
                : asset('frontend/images/default-image.png');

            $details = getEntryDetails($typeId, $entry);

            $html .= '<div class="entry">';
            $html .= view('frontend.entry-hover-animation', [
                'collection_type_id' => $typeId,
                'entry_href' => $details['entry_href'],
                'entry_target' => $details['entry_target'],
                'image_path' => $image_path,
                'entry_title' => $details['entry_title'],
                'entry_position' => $details['entry_position'] ?? null,
                'entry_text' => $details['entry_text'],
                'title_position' => 'bottom:15px;',
                'with_label' => '1',
                'labels_position' => 'top:15px;',
                'entry_type_name' => $entry->type?->name,
                'labels' => getEntryLabels($entry),
                'button_text' => 'More',
                'button_text_arabic' => 'المزيد',
                'button_bg_color' => '#F1F1F1',
                'featured' => '0',
                'event_category_name' => $entry->eventCategory?->name,
                'event_start_date' => $entry->event_start_date,
                'event_end_date' => $entry->event_end_date,
                'program_start_date' => $entry->program_start_date,
                'program_end_date' => $entry->program_end_date,
                'project_categories' => $entry->projectCategoriesName(json_decode($entry->project_categories_id ?? '[]', true) ?? []),
                'project_countries' => $entry->projectCountries(json_decode($entry->project_countries_id ?? '[]', true) ?? []),
                'grantee_categories' => $entry->granteeCategories(json_decode($entry->grantee_categories_id ?? '[]', true) ?? []),
                'grantee_country' => $entry->granteeCountry?->name,
                'jury_country_id' => $entry->jury_country_id,
                'resource_category_name' => $entry->resourceCategory?->name,
                'resource_date' => $entry->resource_date,
                'news_date' => $entry->news_date,
            ])->render();
            $html .= '</div>';
        }

        return $html;
    }
}
