<?php
// ============================================================
// FLEXI EDUCATIONAL CONSULT
// NEWS ARTICLE VIEWER
//
// Supports:
//   **Bold text**
//   *Italic text*
//   ✳️ Sub-header
//   # Main heading
//   ## Sub-heading
//   ### Small heading
//   > Important notice
//   • Bullet points
//   - Bullet points
//   1. Numbered lists
//   --- Divider
//   [[TABLE_1]]
//   [[TABLE_2]]
//   etc.
//
// Legacy articles with the old tableData format are also supported.
// ============================================================




// ============================================================
// GET ARTICLE ID / SLUG
// ============================================================

$newsId   = isset($_GET['id'])   ? trim($_GET['id'])   : '';
$newsSlug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

// News search is keyword-based. The title and slug are both searched
// so visitors can search naturally without knowing the exact slug.
$newsSearch = isset($_GET['news_search'])
    ? trim((string)$_GET['news_search'])
    : '';

$searchResults = [];
$otherNews = [];
$subscriptionMessage = '';
$subscriptionType = '';



// ============================================================
// SUPPORT CLEAN PATH URLS
//
// /news/{slug}
// /news/id/{docId}
// ============================================================

$requestPath =
    parse_url(
        $_SERVER['REQUEST_URI'] ?? '',
        PHP_URL_PATH
    ) ?: '';


if (
    preg_match(
        '#^/news/([a-zA-Z0-9][a-zA-Z0-9_-]*)/?$#',
        $requestPath,
        $m
    )
) {

    $newsSlug = $m[1];

} elseif (
    preg_match(
        '#^/news/id/([a-zA-Z0-9_-]+)/?$#',
        $requestPath,
        $m
    )
) {

    $newsId = $m[1];

}


// ============================================================
// REDIRECT OLD QUERY-STYLE URLS
// ============================================================

$script =
    basename(
        $_SERVER['SCRIPT_NAME'] ?? ''
    );


if (
    $script === 'news-view.php' &&
    strpos(
        $requestPath,
        'news-view.php'
    ) !== false &&
    ($newsSlug || $newsId)
) {

    $clean = $newsSlug
        ? '/news/' . rawurlencode($newsSlug)
        : '/news/id/' . rawurlencode($newsId);

    header(
        'Location: ' . $clean,
        true,
        301
    );

    exit;
}


// ============================================================
// DEFAULT SEO VALUES
// ============================================================

$pageTitle =
    "Flexi Tutors | News Update";

$pageDesc =
    "Read the latest educational news, JAMB updates, WAEC notices, and admission guides on Flexi Educational Consult.";

$pageImage =
    "https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg";


// Always emit the site's preferred HTTPS, www canonical host.
// Use the rewritten request path only; tracking/search query strings are excluded.
$canonicalPath = $requestPath !== '' ? $requestPath : '/';
$pageUrl = 'https://www.flexieduconsult.com.ng' . $canonicalPath;


// ============================================================
// NEWS SEARCH / OTHER NEWS
// ============================================================

$supabaseUrl =
    "https://ryvauylmymcvbvvlaceb.supabase.co";

$supabaseKey =
    "sb_publishable_zF84MIhSPOZ3MXth_LLqDA_yQ4pIvp6";

function supabase_get_rows($url, $key) {

    // Prefer PHP cURL when available. Some hosting environments
    // disable allow_url_fopen, which makes file_get_contents()
    // silently fail for HTTPS API requests.
    if (function_exists('curl_init')) {

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_HTTPHEADER => [
                'apikey: ' . $key,
                'Authorization: Bearer ' . $key,
                'Accept: application/json'
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response !== false && $httpCode >= 200 && $httpCode < 300) {
            $rows = json_decode($response, true);
            return is_array($rows) ? $rows : [];
        }

        return [];
    }

    // Fallback for servers without the cURL extension.
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' =>
                "apikey: {$key}\r\n" .
                "Authorization: Bearer {$key}\r\n" .
                "Accept: application/json\r\n",
            'timeout' => 20,
            'ignore_errors' => true
        ]
    ]);

    $response = @file_get_contents($url, false, $context);

    if ($response === false) {
        return [];
    }

    $rows = json_decode($response, true);

    return is_array($rows) ? $rows : [];
}


// ------------------------------------------------------------
// KEYWORD / SEO SEARCH
//
// Search is intentionally keyword-based.
// The slug is used behind the scenes as an SEO/search field,
// but visitors do NOT need to know or paste the exact slug.
// ------------------------------------------------------------

if ($newsSearch !== '') {

    // Keyword search across both title and slug.
    // Visitors can search naturally, for example:
    // "JAMB portal", "admission 2026", or "WAEC result".
    $rawTerms =
        preg_split(
            '/\s+/u',
            $newsSearch,
            -1,
            PREG_SPLIT_NO_EMPTY
        );

    $terms = [];

    foreach ($rawTerms as $rawTerm) {

        // Keep normal word characters. Remove only characters that can
        // interfere with a PostgREST filter expression.
        $term =
            preg_replace(
                '/[^\p{L}\p{N}_\/-]/u',
                '',
                $rawTerm
            );

        if ($term !== '' && mb_strlen($term) >= 2) {
            $terms[] = $term;
        }
    }

    $terms = array_values(array_unique($terms));

    if (!empty($terms)) {

        $orParts = [];

        foreach ($terms as $term) {
            // Search the fields visitors are most likely to expect.
            // This makes searches such as "Yaba", "YABATECH",
            // "admission", or "JAMB portal" useful even when
            // the exact article slug is unknown.
            $safeTerm = str_replace(
                ['*', ',', '(', ')'],
                '',
                $term
            );

            if ($safeTerm === '') {
                continue;
            }

            $orParts[] = 'slug.ilike.*' . $safeTerm . '*';
            $orParts[] = 'title.ilike.*' . $safeTerm . '*';
            $orParts[] = 'content.ilike.*' . $safeTerm . '*';
            $orParts[] = 'seo_title.ilike.*' . $safeTerm . '*';
            $orParts[] = 'meta_description.ilike.*' . $safeTerm . '*';
            $orParts[] = 'focus_keyword.ilike.*' . $safeTerm . '*';
        }

        $or = '(' . implode(',', $orParts) . ')';

        $searchUrl =
            $supabaseUrl .
            "/rest/v1/news?" .
            "select=id,title,image_url,slug,timestamp" .
            "&or=" .
            rawurlencode($or) .
            "&order=timestamp.desc" .
            "&limit=12";

        $searchResults =
            supabase_get_rows(
                $searchUrl,
                $supabaseKey
            );

    } else {
        $searchResults = [];
    }
}


// ------------------------------------------------------------
// SERVER-RENDER OTHER NEWS
// ------------------------------------------------------------

$otherNewsUrl =
    $supabaseUrl .
    "/rest/v1/news?" .
    "select=id,title,image_url,slug,timestamp" .
    "&order=timestamp.desc" .
    "&limit=8";

$otherNewsRows =
    supabase_get_rows(
        $otherNewsUrl,
        $supabaseKey
    );

foreach (
    $otherNewsRows
    as $newsItem
) {

    if (
        !empty($newsId) &&
        isset($newsItem['id']) &&
        (string)$newsItem['id'] ===
        (string)$newsId
    ) {
        continue;
    }

    if (
        !empty($newsSlug) &&
        isset($newsItem['slug']) &&
        (string)$newsItem['slug'] ===
        (string)$newsSlug
    ) {
        continue;
    }

    $otherNews[] = $newsItem;

    if (count($otherNews) >= 6) {
        break;
    }
}


// ============================================================
// ARTICLE DATA
// ============================================================

$article = [

    'title'     => '',
    'content'   => '',
    'imageUrl'  => '',
    'tableData' => '',
    'pdfUrl'    => '',
    'timestamp' => null,
    'slug'      => $newsSlug,
    'id'        => $newsId,

];


// ============================================================
// FETCH NEWS FROM SUPABASE
// ============================================================

if ($newsId || $newsSlug) {

    $articleUrl = '';

    if ($newsSlug !== '') {

        $articleUrl =
            $supabaseUrl .
            "/rest/v1/news?" .
            "select=id,title,content,image_url,pdf_url,table_data,timestamp,seo_title,meta_description,focus_keyword,slug" .
            "&slug=ilike." .
            rawurlencode($newsSlug) .
            "&limit=1";

    } elseif ($newsId !== '') {

        $articleUrl =
            $supabaseUrl .
            "/rest/v1/news?" .
            "select=id,title,content,image_url,pdf_url,table_data,timestamp,seo_title,meta_description,focus_keyword,slug" .
            "&id=eq." .
            rawurlencode($newsId) .
            "&limit=1";

    }

    if ($articleUrl !== '') {

        $articleRows =
            supabase_get_rows(
                $articleUrl,
                $supabaseKey
            );

        if (!empty($articleRows[0]) && is_array($articleRows[0])) {

            $row = $articleRows[0];

            // ------------------------------------------------
            // SEO TITLE
            // ------------------------------------------------

            if (!empty($row['seo_title'])) {

                $pageTitle =
                    $row['seo_title'] .
                    " | Flexi Educational Consult";

            } elseif (!empty($row['title'])) {

                $pageTitle =
                    $row['title'] .
                    " | Flexi Educational Consult";

            }


            // ------------------------------------------------
            // META DESCRIPTION
            // ------------------------------------------------

            if (!empty($row['meta_description'])) {

                $pageDesc =
                    $row['meta_description'];

            } elseif (!empty($row['content'])) {

                $cleanDescription =
                    preg_replace(
                        '/\[\[TABLE_\d+\]\]/',
                        '',
                        (string)$row['content']
                    );

                $cleanDescription =
                    preg_replace(
                        '/[*✳️#>]/u',
                        '',
                        $cleanDescription
                    );

                $pageDesc =
                    mb_substr(
                        trim(
                            strip_tags(
                                $cleanDescription
                            )
                        ),
                        0,
                        155
                    ) . "...";

            }


            // ------------------------------------------------
            // IMAGE
            // ------------------------------------------------

            if (!empty($row['image_url'])) {

                $pageImage =
                    $row['image_url'];

            }


            // ------------------------------------------------
            // FULL ARTICLE DATA
            // ------------------------------------------------

            $article['title'] =
                $row['title'] ?? '';

            $article['content'] =
                $row['content'] ?? '';

            $article['imageUrl'] =
                $row['image_url'] ?? '';

            $article['tableData'] =
                $row['table_data'] ?? '';

            $article['pdfUrl'] =
                $row['pdf_url'] ?? '';

            $article['id'] =
                $row['id'] ?? $newsId;

            $article['slug'] =
                $row['slug'] ?? $newsSlug;

            $article['timestamp'] =
                $row['timestamp'] ?? null;


            // ------------------------------------------------
            // CANONICAL URL
            // ------------------------------------------------

            if (!empty($article['slug'])) {

                $pageUrl =
                    'https://www.flexieduconsult.com.ng/news/' .
                    rawurlencode(
                        $article['slug']
                    );

            } elseif (!empty($article['id'])) {

                $pageUrl =
                    'https://www.flexieduconsult.com.ng/news/id/' .
                    rawurlencode(
                        $article['id']
                    );

            }

        }

    }

}


// ============================================================
// BASIC HTML ESCAPE
// ============================================================

function h($str) {

    return htmlspecialchars(
        (string)$str,
        ENT_QUOTES,
        'UTF-8'
    );

}


// ============================================================
// INLINE FORMATTER
//
// IMPORTANT:
// Raw article HTML is NEVER allowed.
//
// Text is escaped first.
// Then only our supported formatting
// syntax is converted into safe HTML.
// ============================================================

function flexi_inline_format($text) {

    $text =
        htmlspecialchars(
            (string)$text,
            ENT_QUOTES,
            'UTF-8'
        );


    // ----------------------------------------------------------
    // Inline code
    // ----------------------------------------------------------

    $text =
        preg_replace(
            '/`([^`]+)`/',
            '<code>$1</code>',
            $text
        );


    // ----------------------------------------------------------
    // Bold
    //
    // **text**
    // ----------------------------------------------------------

    $text =
        preg_replace(
            '/\*\*(.+?)\*\*/s',
            '<strong>$1</strong>',
            $text
        );


    // ----------------------------------------------------------
    // Italic
    //
    // *text*
    // ----------------------------------------------------------

    $text =
        preg_replace(
            '/(^|[^\*])\*([^*\n]+)\*(?!\*)/',
            '$1<em>$2</em>',
            $text
        );


    return $text;

}


// ============================================================
// EXTRACT NEW TABLES
//
// New admin format:
//
// <!--FLEXI_TABLE:TABLE_1-->
// <table>...</table>
// <!--END_FLEXI_TABLE-->
//
// <!--FLEXI_TABLE:TABLE_2-->
// ...
// ============================================================

function flexi_extract_tables($tableData) {

    $tables = [];


    if (
        empty($tableData) ||
        !is_string($tableData)
    ) {

        return $tables;

    }


    preg_match_all(

        '/<!--FLEXI_TABLE:(TABLE_\d+)-->([\s\S]*?)<!--END_FLEXI_TABLE-->/',

        $tableData,

        $matches,
        PREG_SET_ORDER

    );


    foreach (
        $matches
        as $match
    ) {

        $tableId =
            $match[1];


        $tableHtml =
            $match[2];


        /*
         * The table HTML is generated
         * by the admin table builder.
         *
         * We still strip dangerous script/
         * iframe/object tags if somebody somehow
         * manages to put them into tableData.
         */

        $tableHtml =
            preg_replace(
                '/<\s*(script|iframe|object|embed|form)[^>]*>[\s\S]*?<\s*\/\s*\1\s*>/i',
                '',
                $tableHtml
            );


        $tables[$tableId] =
            $tableHtml;

    }


    return $tables;

}


// ============================================================
// RENDER ARTICLE CONTENT
//
// Supports:
//
// ✳️ Header
// # Header
// ## Header
// ### Header
// > Notice
// • bullet
// - bullet
// 1. numbered
// ---
// [[TABLE_1]]
// [[TABLE_2]]
// **bold**
// *italic*
// `code`
// ============================================================

function flexi_render_article_content(
    $content,
    $tableData = ''
) {

    if (
        trim(
            (string)$content
        ) === ''
    ) {

        return '';

    }


    $tables =
        flexi_extract_tables(
            $tableData
        );


    /*
     * Determine whether this is a new-format
     * article containing table markers.
     */

    $hasTableMarkers =
        preg_match(
            '/\[\[TABLE_\d+\]\]/',
            $content
        );


    $lines =
        preg_split(
            "/\r\n|\r|\n/",
            $content
        );


    $html = '';

    $inUL = false;
    $inOL = false;


    // ----------------------------------------------------------
    // CLOSE LISTS
    // ----------------------------------------------------------

    $closeLists =
        function() use (
            &$html,
            &$inUL,
            &$inOL
        ) {

            if ($inUL) {

                $html .= '</ul>';

                $inUL = false;

            }


            if ($inOL) {

                $html .= '</ol>';

                $inOL = false;

            }

        };


    // ----------------------------------------------------------
    // PROCESS EACH LINE
    // ----------------------------------------------------------

    foreach (
        $lines
        as $line
    ) {

        $rawLine =
            trim(
                $line
            );


        // ------------------------------------------------------
        // EMPTY LINE
        // ------------------------------------------------------

        if (
            $rawLine === ''
        ) {

            $closeLists();

            continue;

        }


        // ------------------------------------------------------
        // TABLE MARKER
        //
        // [[TABLE_1]]
        // ------------------------------------------------------

        if (
            preg_match(
                '/^\[\[(TABLE_\d+)\]\]$/',
                $rawLine,
                $tableMatch
            )
        ) {

            $closeLists();


            $tableId =
                $tableMatch[1];


            if (
                isset(
                    $tables[$tableId]
                )
            ) {

                $html .=
                    '<div class="article-table">' .
                    $tables[$tableId] .
                    '</div>';

            } else {

                /*
                 * Don't expose broken marker
                 * prominently to readers.
                 */

                $html .=
                    '<div class="missing-table">' .
                    'Table unavailable' .
                    '</div>';

            }


            continue;

        }


        // ------------------------------------------------------
        // DIVIDER
        //
        // ---
        // ***
        // ------------------------------------------------------

        if (
            $rawLine === '---' ||
            $rawLine === '***'
        ) {

            $closeLists();

            $html .= '<hr>';

            continue;

        }


        // ------------------------------------------------------
        // ✳️ SUB HEADER
        // ------------------------------------------------------

        if (
            mb_substr(
                $rawLine,
                0,
                3
            ) === '✳️ '
        ) {

            $closeLists();


            $heading =
                mb_substr(
                    $rawLine,
                    3
                );


            $html .=
                '<h2>' .
                flexi_inline_format(
                    $heading
                ) .
                '</h2>';


            continue;

        }


        // ------------------------------------------------------
        // ### SMALL HEADING
        //
        // Must be checked before ##
        // and #
        // ------------------------------------------------------

        if (
            substr(
                $rawLine,
                0,
                4
            ) === '### '
        ) {

            $closeLists();


            $heading =
                substr(
                    $rawLine,
                    4
                );


            $html .=
                '<h4>' .
                flexi_inline_format(
                    $heading
                ) .
                '</h4>';


            continue;

        }


        // ------------------------------------------------------
        // ## SUB HEADING
        // ------------------------------------------------------

        if (
            substr(
                $rawLine,
                0,
                3
            ) === '## '
        ) {

            $closeLists();


            $heading =
                substr(
                    $rawLine,
                    3
                );


            $html .=
                '<h3>' .
                flexi_inline_format(
                    $heading
                ) .
                '</h3>';


            continue;

        }


        // ------------------------------------------------------
        // # MAIN ARTICLE HEADING
        // ------------------------------------------------------

        if (
            substr(
                $rawLine,
                0,
                2
            ) === '# '
        ) {

            $closeLists();


            $heading =
                substr(
                    $rawLine,
                    2
                );


            $html .=
                '<h2>' .
                flexi_inline_format(
                    $heading
                ) .
                '</h2>';


            continue;

        }


        // ------------------------------------------------------
        // BLOCKQUOTE
        //
        // > Notice
        // ------------------------------------------------------

        if (
            substr(
                $rawLine,
                0,
                2
            ) === '> '
        ) {

            $closeLists();


            $notice =
                substr(
                    $rawLine,
                    2
                );


            $html .=
                '<blockquote>' .
                flexi_inline_format(
                    $notice
                ) .
                '</blockquote>';


            continue;

        }


        // ------------------------------------------------------
        // BULLET
        //
        // • Item
        // ------------------------------------------------------

        if (
            mb_substr(
                $rawLine,
                0,
                2
            ) === '• '
        ) {

            if (!$inUL) {

                if ($inOL) {

                    $html .= '</ol>';

                    $inOL = false;

                }

                $html .= '<ul>';

                $inUL = true;

            }


            $item =
                mb_substr(
                    $rawLine,
                    2
                );


            $html .=
                '<li>' .
                flexi_inline_format(
                    $item
                ) .
                '</li>';


            continue;

        }


        // ------------------------------------------------------
        // DASH BULLET
        //
        // - Item
        // ------------------------------------------------------

        if (
            substr(
                $rawLine,
                0,
                2
            ) === '- '
        ) {

            if (!$inUL) {

                if ($inOL) {

                    $html .= '</ol>';

                    $inOL = false;

                }

                $html .= '<ul>';

                $inUL = true;

            }


            $item =
                substr(
                    $rawLine,
                    2
                );


            $html .=
                '<li>' .
                flexi_inline_format(
                    $item
                ) .
                '</li>';


            continue;

        }


        // ------------------------------------------------------
        // NUMBERED LIST
        //
        // 1. Item
        // 2. Item
        // ------------------------------------------------------

        if (
            preg_match(
                '/^\d+\.\s+(.+)$/',
                $rawLine,
                $numberMatch
            )
        ) {

            if (!$inOL) {

                if ($inUL) {

                    $html .= '</ul>';

                    $inUL = false;

                }

                $html .= '<ol>';

                $inOL = true;

            }


            $item =
                $numberMatch[1];


            $html .=
                '<li>' .
                flexi_inline_format(
                    $item
                ) .
                '</li>';


            continue;

        }


        // ------------------------------------------------------
        // NORMAL PARAGRAPH
        // ------------------------------------------------------

        $closeLists();


        $html .=
            '<p>' .
            flexi_inline_format(
                $rawLine
            ) .
            '</p>';

    }


    // ----------------------------------------------------------
    // CLOSE ANY REMAINING LIST
    // ----------------------------------------------------------

    $closeLists();


    // ==========================================================
    // LEGACY TABLE SUPPORT
    //
    // Older articles used:
    //
    // content = article
    // tableData = table
    //
    // If no [[TABLE_X]] marker exists,
    // keep the old table at the bottom.
    // ==========================================================

    if (
        !$hasTableMarkers &&
        !empty($tableData)
    ) {

        /*
         * If tableData is the old plain HTML
         * format, render it as-is.
         *
         * If it is the new marker format,
         * render all extracted tables.
         */

        if (
            !empty($tables)
        ) {

            foreach (
                $tables
                as $legacyTable
            ) {

                $html .=
                    '<div class="article-table legacy-table">' .
                    $legacyTable .
                    '</div>';

            }

        } else {

            /*
             * Remove dangerous container tags
             * while preserving the existing
             * table HTML.
             */

            $legacyTable =
                preg_replace(
                    '/<\s*(script|iframe|object|embed|form)[^>]*>[\s\S]*?<\s*\/\s*\1\s*>/i',
                    '',
                    $tableData
                );


            $html .=
                '<div class="article-table legacy-table">' .
                $legacyTable .
                '</div>';

        }

    }


    return $html;

}


// ============================================================
// RENDER ARTICLE BODY
// ============================================================

$renderedArticleContent =
    flexi_render_article_content(
        $article['content'],
        $article['tableData']
    );


// ============================================================
// PDF PREVIEW
// ============================================================

$pdfPreview = '';

if (
    !empty(
        $article['pdfUrl']
    )
) {

    $pdfPreview =
        $article['pdfUrl'];


    if (
        strpos(
            $pdfPreview,
            'res.cloudinary.com'
        ) !== false
    ) {

        $pdfPreview =
            str_replace(
                '/upload/',
                '/upload/w_800,c_limit,q_auto,f_jpg/pg_1/',
                $pdfPreview
            );


        $pdfPreview =
            preg_replace(
                '/\.pdf\b/i',
                '.jpg',
                $pdfPreview
            );

    }

}

$hasValidArticle = trim((string)($article['title'] ?? '')) !== '';
$isIndexableArticle = $hasValidArticle && $newsSearch === '';
$isMissingArticleRequest = ($newsId !== '' || $newsSlug !== '') && !$hasValidArticle;
if ($isMissingArticleRequest) {
    http_response_code(404);
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">


    <?php if ($isIndexableArticle): ?>
    <script
        async
        src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9836330764964180"
        crossorigin="anonymous">
    </script>
    <?php endif; ?>


    <link
        rel="icon"
        type="image/png"
        sizes="32x32"
        href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg"
    >

    <link
        rel="icon"
        type="image/png"
        sizes="16x16"
        href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg"
    >

    <link
        rel="apple-touch-icon"
        sizes="180x180"
        href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg"
    >


    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >


    <title id="page-title">
        <?php echo h($pageTitle); ?>
    </title>


    <meta
        name="description"
        content="<?php echo h($pageDesc); ?>"
    >


    <link
        rel="canonical"
        href="<?php echo h($pageUrl); ?>"
    >


    <!-- ======================================================
         OPEN GRAPH
    ======================================================= -->

    <meta
        property="og:title"
        content="<?php echo h($pageTitle); ?>"
    >

    <meta
        property="og:description"
        content="<?php echo h($pageDesc); ?>"
    >

    <meta
        property="og:image"
        content="<?php echo h($pageImage); ?>"
    >

    <meta
        property="og:url"
        content="<?php echo h($pageUrl); ?>"
    >

    <meta
        property="og:type"
        content="article"
    >


    <!-- ======================================================
         TWITTER
    ======================================================= -->

    <meta
        name="twitter:card"
        content="summary_large_image"
    >

    <meta
        name="twitter:title"
        content="<?php echo h($pageTitle); ?>"
    >

    <meta
        name="twitter:description"
        content="<?php echo h($pageDesc); ?>"
    >

    <meta
        name="twitter:image"
        content="<?php echo h($pageImage); ?>"
    >


    <!-- ======================================================
         STRUCTURED DATA
    ======================================================= -->

    <?php if (!empty($article['title'])): ?>

    <script type="application/ld+json">

    <?php

    echo json_encode(
        [
            "@context" => "https://schema.org",

            "@type" => "NewsArticle",

            "headline" =>
                $article['title'],

            "description" =>
                $pageDesc,

            "image" =>
                $pageImage,

            "datePublished" =>
                $article['timestamp']
                ?? date('c'),

            "author" => [
                "@type" =>
                    "Organization",

                "name" =>
                    "Flexi Educational Consult"
            ],

            "publisher" => [

                "@type" =>
                    "Organization",

                "name" =>
                    "Flexi Educational Consult",

                "logo" => [

                    "@type" =>
                        "ImageObject",

                    "url" =>
                        "https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg"

                ]

            ],

            "mainEntityOfPage" =>
                $pageUrl

        ],

        JSON_UNESCAPED_SLASHES |
        JSON_UNESCAPED_UNICODE |
        JSON_HEX_TAG |
        JSON_HEX_AMP |
        JSON_HEX_APOS |
        JSON_HEX_QUOT

    );

    ?>

    </script>

    <?php endif; ?>


    <link
        rel="stylesheet"
        type="text/css"
        href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css"
    >


    <style>

        :root {

            --blue: #003366;
            --green: #2E8B57;
            --yellow: #FFD700;

            --bg: #f4f7f6;
            --text: #333;
            --muted: #888;

            --radius: 12px;

            --shadow:
                0 4px 18px rgba(0,0,0,0.06);

        }


        * {
            box-sizing: border-box;
        }


        body {

            font-family:
                'Segoe UI',
                system-ui,
                -apple-system,
                sans-serif;

            background:
                var(--bg);

            margin: 0;

            padding: 0;

            color:
                var(--text);

            line-height:
                1.6;

            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;

        }


        /* ====================================================
           HEADER
        ==================================================== */

        header {

            background:
                var(--blue);

            color:
                white;

            height:
                52px;

            display:
                flex;

            align-items:
                center;

            padding:
                0 20px;

            border-bottom:
                3px solid var(--green);

            position:
                sticky;

            top:
                0;

            z-index:
                1000;

        }


        .back-btn {

            color:
                white;

            text-decoration:
                none;

            font-size:
                22px;

            margin-right:
                14px;

            line-height:
                1;

        }


        .header-title {

            font-weight:
                600;

            font-size:
                15px;

        }


        /* ====================================================
           CONTAINER
        ==================================================== */

        .container {

            max-width:
                920px;

            margin:
                24px auto;

            width:
                94%;

            padding-bottom:
                48px;

        }


        /* ====================================================
           ARTICLE CARD
        ==================================================== */

        .content-card {

            background:
                white;

            border-radius:
                var(--radius);

            overflow:
                hidden;

            box-shadow:
                var(--shadow);

            margin-bottom:
                24px;

        }


        .main-img {

            width:
                100%;

            max-height:
                420px;

            object-fit:
                contain;

            background:
                #001f3f;

            display:
                block;

        }


        .article-body {

            padding:
                24px 28px 28px;

        }


        .article-title {

            color:
                var(--blue);

            font-size:
                1.65rem;

            line-height:
                1.3;

            margin:
                0 0 10px 0;

            font-weight:
                700;

        }


        .article-date {

            color:
                var(--muted);

            font-size:
                13px;

            margin-bottom:
                18px;

            border-bottom:
                1px solid #eee;

            padding-bottom:
                12px;

        }


        /* ====================================================
           ARTICLE CONTENT
        ==================================================== */

        .article-text {

            color:
                #333;

            line-height:
                1.85;

            font-size:
                16px;

            word-wrap:
                break-word;

            overflow-wrap:
                anywhere;

        }


        .article-text p {

            margin:
                0 0 18px;

        }


        .article-text strong {

            font-weight:
                700;

            color:
                #222;

        }


        .article-text em {

            font-style:
                italic;

        }


        .article-text h2 {

            color:
                var(--blue);

            font-size:
                1.35rem;

            line-height:
                1.35;

            margin:
                28px 0 12px;

            padding-bottom:
                6px;

            border-bottom:
                2px solid #e8eeee;

        }


        .article-text h3 {

            color:
                var(--green);

            font-size:
                1.18rem;

            line-height:
                1.4;

            margin:
                24px 0 10px;

        }


        .article-text h4 {

            color:
                #444;

            font-size:
                1.05rem;

            line-height:
                1.4;

            margin:
                20px 0 8px;

        }


        .article-text ul,
        .article-text ol {

            margin:
                8px 0 20px;

            padding-left:
                28px;

        }


        .article-text li {

            margin-bottom:
                7px;

        }


        .article-text blockquote {

            margin:
                20px 0;

            padding:
                13px 16px;

            background:
                #f1f7f4;

            border-left:
                5px solid var(--green);

            border-radius:
                0 8px 8px 0;

            color:
                #444;

            font-style:
                normal;

        }


        .article-text hr {

            border:
                0;

            border-top:
                2px solid #e5e5e5;

            margin:
                28px 0;

        }


        .article-text code {

            background:
                #f0f0f0;

            padding:
                2px 5px;

            border-radius:
                4px;

            font-size:
                0.9em;

        }


        /* ====================================================
           TABLES
        ==================================================== */

        .article-table {

            width:
                100%;

            overflow-x:
                auto;

            margin:
                24px 0;

            padding:
                0;

            -webkit-overflow-scrolling:
                touch;

        }


        .article-table table {

            width:
                100%;

            min-width:
                500px;

            border-collapse:
                collapse;

            font-size:
                14px;

            background:
                white;

        }


        .article-table th,
        .article-table td {

            border:
                1px solid #ddd;

            padding:
                10px;

            text-align:
                left;

            vertical-align:
                top;

        }


        .article-table th {

            background:
                var(--blue);

            color:
                white;

            font-weight:
                700;

        }


        .article-table tr:nth-child(even) {

            background:
                #f9f9f9;

        }


        .article-table tr:hover {

            background:
                #f1f5f3;

        }


        .missing-table {

            border:
                1px dashed #ccc;

            background:
                #fafafa;

            color:
                #888;

            padding:
                12px;

            text-align:
                center;

            margin:
                20px 0;

            border-radius:
                6px;

        }


        /* ====================================================
           SHARE
        ==================================================== */

        .share-box {

            margin-top:
                28px;

            padding-top:
                18px;

            border-top:
                1px solid #eee;

            display:
                flex;

            flex-wrap:
                wrap;

            gap:
                10px;

            align-items:
                center;

        }


        .share-btn {

            background:
                var(--green);

            color:
                white;

            border:
                none;

            padding:
                9px 16px;

            border-radius:
                6px;

            cursor:
                pointer;

            font-weight:
                600;

            font-size:
                13px;

            text-decoration:
                none;

            display:
                inline-block;

        }


        .share-btn:hover {

            opacity:
                0.92;

        }


        /* ====================================================
           PDF
        ==================================================== */

        .pdf-section {

            margin-top:
                28px;

            padding-top:
                22px;

            border-top:
                2px dashed #eee;

        }


        .pdf-preview {

            width:
                100%;

            max-height:
                550px;

            border:
                1px solid #ddd;

            border-radius:
                8px;

            margin-bottom:
                12px;

            background:
                #f0f0f0;

            overflow-y:
                auto;

            display:
                flex;

            flex-direction:
                column;

            align-items:
                center;

        }


        .download-btn {

            display:
                inline-flex;

            align-items:
                center;

            gap:
                8px;

            background:
                var(--green);

            color:
                white;

            padding:
                8px 16px;

            text-decoration:
                none;

            border-radius:
                4px;

            font-weight:
                bold;

            font-size:
                14px;

        }


        .download-btn:hover {

            opacity:
                0.9;

        }


        .download-btn svg {

            width:
                18px;

            height:
                18px;

            fill:
                currentColor;

        }


        /* ====================================================
           COMMENTS
        ==================================================== */

        .comment-section {

            background:
                white;

            border-radius:
                var(--radius);

            padding:
                24px 28px;

            box-shadow:
                var(--shadow);

            margin-bottom:
                24px;

        }


        .comment-box {

            border-bottom:
                1px solid #eee;

            padding:
                12px 0;

        }


        .comment-name {

            font-weight:
                bold;

            color:
                var(--blue);

            font-size:
                14px;

        }


        .comment-text {

            font-size:
                14px;

            color:
                #555;

            margin:
                4px 0;

        }


        .comment-date {

            font-size:
                11px;

            color:
                #aaa;

        }


        .add-comment {

            margin-top:
                20px;

        }


        input,
        textarea {

            width:
                100%;

            padding:
                11px 12px;

            margin-bottom:
                10px;

            border:
                1px solid #ddd;

            border-radius:
                6px;

            font-family:
                inherit;

            font-size:
                14px;

            -webkit-user-select:
                auto;

            -moz-user-select:
                auto;

            -ms-user-select:
                auto;

            user-select:
                auto;

        }


        .comment-btn {

            background:
                var(--blue);

            color:
                white;

            border:
                none;

            padding:
                12px;

            width:
                100%;

            border-radius:
                6px;

            font-weight:
                bold;

            cursor:
                pointer;

            font-size:
                14px;

        }


        .comment-btn:hover {

            opacity:
                0.92;

        }


        /* ====================================================
           LOADER / NOT FOUND
        ==================================================== */

        #loader {

            text-align:
                left;

            background:
                white;

            padding:
                32px;

            border-radius:
                var(--radius);

            box-shadow:
                var(--shadow);

            color:
                var(--blue);

        }


        #loader h2 {

            color:
                var(--blue);

            margin-top:
                0;

        }


        #loader p {

            color:
                #555;

            line-height:
                1.6;

        }


        /* ====================================================
           NEWS SEARCH
        ==================================================== */

        .news-search-box {

            margin-bottom:
                16px;

        }


        .news-search-form {

            display:
                flex;

            gap:
                8px;

            align-items:
                stretch;

        }


        .news-search-form input {

            flex:
                1;

            margin:
                0;

            border:
                1px solid #d7dfdc;

            border-radius:
                8px;

            min-width:
                0;

        }


        .news-search-btn {

            border:
                none;

            background:
                var(--green);

            color:
                white;

            padding:
                0 18px;

            border-radius:
                8px;

            font-weight:
                700;

            cursor:
                pointer;

            white-space:
                nowrap;

        }


        .search-hint {

            margin:
                7px 0 0;

            color:
                #888;

            font-size:
                12px;

        }


        .search-results {

            margin-top:
                16px;

        }


        .search-results-title {

            color:
                var(--blue);

            font-size:
                14px;

            font-weight:
                700;

            margin:
                0 0 10px;

        }


        .no-search-results {

            color:
                #777;

            font-size:
                14px;

            padding:
                8px 0;

        }


        /* ====================================================
           NEWS SUBSCRIPTION
        ==================================================== */

        .news-subscribe {

            margin-top:
                22px;

            padding:
                18px;

            background:
                rgba(46,139,87,0.08);

            border:
                1px solid rgba(46,139,87,0.22);

            border-radius:
                10px;

        }


        .news-subscribe h5 {

            color:
                #ffffff;

            margin:
                0 0 6px;

            font-size:
                15px;

        }


        .news-subscribe p {

            color:
                #94a3b8;

            margin:
                0 0 12px;

            line-height:
                1.5;

            font-size:
                13px;

        }


        .news-subscribe-form {

            display:
                flex;

            gap:
                8px;

        }


        .news-subscribe-form input {

            flex:
                1;

            margin:
                0;

            min-width:
                0;

            background:
                #ffffff;

            color:
                #222;

            border:
                1px solid #d8dee5;

        }


        .news-subscribe-btn {

            border:
                none;

            border-radius:
                7px;

            padding:
                0 15px;

            background:
                var(--green);

            color:
                white;

            font-weight:
                700;

            cursor:
                pointer;

            white-space:
                nowrap;

        }


        .news-subscribe-btn:disabled {

            opacity:
                0.6;

            cursor:
                not-allowed;

        }


        .subscription-message {

            margin:
                8px 0 0;

            font-size:
                12px;

            min-height:
                16px;

        }


        .subscription-message.success {

            color:
                #86efac;

        }


        .subscription-message.error {

            color:
                #fca5a5;

        }


        /* ====================================================
           OTHER NEWS
        ==================================================== */

        .other-news-section {

            background:
                white;

            border-radius:
                var(--radius);

            padding:
                24px 28px;

            box-shadow:
                var(--shadow);

            margin-bottom:
                24px;

        }


        .other-news-section h3 {

            color:
                var(--blue);

            margin:
                0 0 18px 0;

            font-size:
                1.2rem;

            border-left:
                4px solid var(--green);

            padding-left:
                12px;

        }


        .other-news-grid {

            display:
                grid;

            grid-template-columns:
                1fr;

            gap:
                12px;

        }


        .other-news-item {

            display:
                flex;

            align-items:
                center;

            gap:
                14px;

            padding:
                12px;

            border:
                1px solid #eee;

            border-radius:
                10px;

            text-decoration:
                none;

            color:
                inherit;

            transition:
                background 0.2s,
                box-shadow 0.2s,
                transform 0.15s;

        }


        .other-news-item:hover {

            background:
                #f8faf9;

            box-shadow:
                0 2px 10px rgba(0,0,0,0.06);

            transform:
                translateY(-1px);

        }


        .other-news-item img {

            width:
                88px;

            height:
                66px;

            object-fit:
                cover;

            border-radius:
                8px;

            border:
                1px solid #e5e5e5;

            flex-shrink:
                0;

            background:
                #001f3f;

        }


        .other-news-item .on-title {

            font-size:
                14px;

            font-weight:
                600;

            color:
                var(--blue);

            line-height:
                1.4;

            flex:
                1;

        }


        .other-news-item .on-arrow {

            color:
                #aaa;

            font-size:
                16px;

            flex-shrink:
                0;

        }


        /* ====================================================
           FOOTER
        ==================================================== */

        .footer {

            background:
                linear-gradient(
                    135deg,
                    #011627 0%,
                    #032038 100%
                );

            color:
                #e2e8f0;

            padding:
                60px 20px 30px;

            margin-top:
                40px;

            border-top:
                4px solid var(--green);

            font-size:
                14px;

        }


        .footer-grid {

            display:
                grid;

            grid-template-columns:
                1.8fr 1.2fr 1.3fr 1fr;

            gap:
                35px;

            max-width:
                1200px;

            margin:
                0 auto;

        }


        .footer h4 {

            color:
                var(--yellow);

            font-size:
                0.9rem;

            text-transform:
                uppercase;

            letter-spacing:
                1.2px;

            margin:
                0 0 16px 0;

            position:
                relative;

            padding-bottom:
                6px;

        }


        .footer h4::after {

            content:
                '';

            position:
                absolute;

            left:
                0;

            bottom:
                0;

            width:
                24px;

            height:
                2px;

            background:
                var(--yellow);

            opacity:
                0.7;

            border-radius:
                2px;

        }


        .footer-about {

            line-height:
                1.7;

            color:
                #94a3b8;

            margin:
                0;

        }


        .footer-links-list {

            list-style:
                none;

            padding:
                0;

            margin:
                0;

        }


        .footer-links-list li {

            margin-bottom:
                10px;

        }


        .footer a {

            color:
                #cbd5e0;

            text-decoration:
                none;

            transition:
                all 0.25s ease;

        }


        .footer-links-list a:hover {

            color:
                var(--yellow);

            transform:
                translateX(4px);

            display:
                inline-block;

        }


        .whatsapp-channel-link {

            color:
                #25D366 !important;

            font-weight:
                600;

            display:
                inline-block;

        }


        .whatsapp-channel-link:hover {

            opacity:
                0.85;

            transform:
                translateX(4px);

        }


        .contact-group {

            margin-bottom:
                16px;

        }


        .contact-group h5 {

            color:
                #ffffff;

            font-size:
                0.82rem;

            text-transform:
                uppercase;

            letter-spacing:
                0.8px;

            margin:
                0 0 6px 0;

            opacity:
                0.9;

        }


        .contact-group a {

            display:
                block;

            color:
                #94a3b8;

            font-size:
                0.88rem;

            margin-bottom:
                4px;

        }


        .contact-group a:hover {

            color:
                #ffffff;

        }


        .footer-bottom {

            max-width:
                1200px;

            margin:
                40px auto 0;

            padding-top:
                20px;

            border-top:
                1px solid rgba(
                    255,
                    255,
                    255,
                    0.08
                );

            text-align:
                center;

            font-size:
                13px;

            color:
                #64748b;

        }


        /* ====================================================
           RESPONSIVE
        ==================================================== */

        @media (min-width: 768px) {

            .container {

                max-width:
                    980px;

                margin:
                    32px auto;

            }


            .article-title {

                font-size:
                    1.85rem;

            }


            .article-text {

                font-size:
                    17px;

                line-height:
                    1.9;

            }


            .article-body {

                padding:
                    28px 36px 36px;

            }


            .main-img {

                max-height:
                    480px;

            }


            .other-news-grid {

                grid-template-columns:
                    1fr 1fr;

                gap:
                    14px;

            }


            .comment-section,
            .other-news-section {

                padding:
                    28px 32px;

            }

        }


        @media (min-width: 1100px) {

            .container {

                max-width:
                    1040px;

            }

        }


        @media (max-width: 900px) {

            .footer-grid {

                grid-template-columns:
                    1fr 1fr;

                gap:
                    30px;

            }

        }


        @media (max-width: 550px) {

            .article-body {

                padding:
                    18px 16px 22px;

            }


            .article-title {

                font-size:
                    1.35rem;

            }


            .article-text {

                font-size:
                    15px;

            }


            .comment-section,
            .other-news-section {

                padding:
                    18px 16px;

            }


            .other-news-item img {

                width:
                    72px;

                height:
                    54px;

            }


            .footer-grid {

                grid-template-columns:
                    1fr;

                gap:
                    28px;

            }

        }

    </style>

</head>


<body
    oncopy="return false"
    oncut="return false"
    onpaste="return false"
    oncontextmenu="return false"
>


<!-- ========================================================
     HEADER
========================================================= -->

<header>

    <a
        href="/index.php"
        class="back-btn"
        aria-label="Back to home"
    >
        ❮
    </a>

    <span class="header-title">
        Full Update
    </span>

</header>


<!-- ========================================================
     MAIN
========================================================= -->

<div class="container">

<?php if ($newsSearch !== '' && empty($newsId) && empty($newsSlug)): ?>

    <div id="loader" style="display:block;">

        <h2 style="margin-bottom:18px;">
            Search News
        </h2>

        <div class="news-search-box" style="max-width:700px;margin:0 auto 20px;">

            <form
                class="news-search-form"
                method="get"
                action="/news-view.php"
            >

                <input
                    type="search"
                    name="news_search"
                    value="<?php echo h($newsSearch); ?>"
                    placeholder="Search news by keywords..."
                    aria-label="Search news by keywords"
                    autocomplete="off"
                    autofocus
                >

                <button
                    type="submit"
                    class="news-search-btn"
                >
                    Search
                </button>

            </form>

            <p class="search-hint">
                Search by keywords, article title, topic, or article content.
            </p>

        </div>

        <div class="search-results" style="max-width:900px;margin:0 auto;">

            <div class="search-results-title">
                Search results for:
                <?php echo h($newsSearch); ?>
            </div>

            <?php if (empty($searchResults)): ?>

                <div class="no-search-results">
                    No matching news was found. Try another keyword, such as Yaba, JAMB, admission, WAEC, or ASUU.
                </div>

            <?php else: ?>

                <div class="other-news-grid">

                    <?php foreach ($searchResults as $item): ?>

                        <?php
                        $searchHref =
                            !empty($item['slug'])
                                ? '/news/' . rawurlencode($item['slug'])
                                : '/news/id/' . rawurlencode($item['id'] ?? '');
                        ?>

                        <a
                            class="other-news-item"
                            href="<?php echo h($searchHref); ?>"
                        >

                            <img
                                src="<?php echo h(
                                    $item['image_url'] ??
                                    'https://via.placeholder.com/88x66'
                                ); ?>"
                                alt="<?php echo h(
                                    $item['title'] ??
                                    'News Update'
                                ); ?>"
                                loading="lazy"
                            >

                            <span class="on-title">
                                <?php echo h(
                                    $item['title'] ??
                                    'News Update'
                                ); ?>
                            </span>

                        </a>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

        <p style="margin-top:24px;">
            <a
                href="/index.php"
                style="color:var(--blue);font-weight:bold;"
            >
                ❮ Back to News Archive
            </a>
        </p>

    </div>

<?php elseif (empty($article['title'])): ?>

    <div id="loader">

        <h2>
            Article Not Found
        </h2>

        <p>

            Please select an update from our

            <a
                href="/index.php"
                style="
                    color:var(--blue);
                    font-weight:bold;
                "
            >
                news archive
            </a>.

        </p>

    </div>


<?php else: ?>


    <div id="article-container">


        <!-- ==================================================
             ARTICLE
        =================================================== -->

        <div class="content-card">


            <?php if (!empty($article['imageUrl'])): ?>

                <img
                    id="news-image"
                    class="main-img"
                    src="<?php echo h($article['imageUrl']); ?>"
                    alt="<?php echo h($article['title']); ?>"
                >

            <?php endif; ?>


            <div class="article-body">


                <!-- ==========================================
                     TITLE
                =========================================== -->

                <h1
                    id="news-title"
                    class="article-title"
                >
                    <?php
                    echo h(
                        $article['title']
                    );
                    ?>
                </h1>


                <!-- ==========================================
                     DATE
                =========================================== -->

                <?php if (!empty($article['timestamp'])): ?>

                    <div
                        id="news-date"
                        class="article-date"
                    >

                        Posted:

                        <?php

                        echo date(
                            'D M j Y',
                            strtotime(
                                $article['timestamp']
                            )
                        );

                        ?>

                    </div>

                <?php endif; ?>


                <!-- ==========================================
                     FORMATTED ARTICLE CONTENT
                     
                     THIS IS THE MAJOR CHANGE.
                     
                     The content is now passed through
                     flexi_render_article_content().
                =========================================== -->

                <div
                    id="news-content"
                    class="article-text"
                >

                    <?php
                    echo $renderedArticleContent;
                    ?>

                </div>


                <!-- ==========================================
                     SHARE
                =========================================== -->

                <div class="share-box">

                    <span
                        style="
                            font-size:13px;
                            font-weight:bold;
                            color:#555;
                        "
                    >
                        Share update:
                    </span>


                    <button
                        class="share-btn"
                        onclick="shareArticle()"
                    >
                        Copy Link
                    </button>


                    <a
                        id="whatsapp-share"
                        href="<?php

                        echo
                            'https://api.whatsapp.com/send?text=' .
                            rawurlencode(
                                $article['title']
                                . ' - '
                                . $pageUrl
                            );

                        ?>"
                        target="_blank"
                        rel="noopener"
                        class="share-btn"
                        style="
                            background:#25D366;
                        "
                    >
                        WhatsApp
                    </a>

                </div>


                <!-- ==========================================
                     PDF
                =========================================== -->

                <?php if (!empty($article['pdfUrl'])): ?>

                    <div
                        id="pdf-container"
                        class="pdf-section"
                    >

                        <div
                            style="
                                display:flex;
                                justify-content:space-between;
                                align-items:center;
                                margin-bottom:10px;
                                flex-wrap:wrap;
                                gap:10px;
                            "
                        >

                            <h4
                                style="
                                    color:var(--blue);
                                    margin:0;
                                "
                            >
                                📎 Attached Document
                            </h4>


                            <a
                                id="pdf-download-link"
                                href="<?php echo h($article['pdfUrl']); ?>"
                                class="download-btn"
                                download
                            >

                                <svg
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z"
                                    />
                                </svg>

                                Download Full PDF

                            </a>

                        </div>


                        <div
                            id="pdf-viewer-container"
                            class="pdf-preview"
                        >

                            <img
                                src="<?php echo h($pdfPreview); ?>"
                                alt="Document Preview"
                                style="
                                    width:100%;
                                    height:auto;
                                    display:block;
                                "
                            >

                        </div>

                    </div>

                <?php endif; ?>


            </div>

        </div>


        <!-- ==================================================
             COMMENTS
        =================================================== -->

        <div class="comment-section">

            <h3
                style="
                    color:var(--blue);
                    margin-top:0;
                "
            >
                Discussion
            </h3>


            <div id="comments-list">

                <p
                    style="
                        color:#999;
                        font-size:14px;
                    "
                >
                    No comments yet.
                    Be the first!
                </p>

            </div>


            <div class="add-comment">

                <h4
                    style="
                        margin-bottom:10px;
                    "
                >
                    Leave a Comment
                </h4>


                <input
                    type="text"
                    id="comm-name"
                    placeholder="Your Name"
                    required
                >


                <textarea
                    id="comm-text"
                    rows="2"
                    placeholder="Write your thoughts..."
                    required
                ></textarea>


                <button
                    class="comment-btn"
                    id="post-comm-btn"
                    onclick="postComment()"
                >
                    Post Comment
                </button>

            </div>

        </div>


        <!-- ==================================================
             OTHER NEWS
        =================================================== -->

        <div
            class="other-news-section"
            id="other-news-section"
        >

            <h3>
                Other News
            </h3>


            <div class="news-search-box">

                <form
                    class="news-search-form"
                    method="get"
                    action="/news-view.php"
                >

                    <input
                        type="search"
                        name="news_search"
                        value="<?php echo h($newsSearch); ?>"
                        placeholder="Search news by keywords..."
                        aria-label="Search news by keywords"
                        autocomplete="off"
                    >

                    <button
                        type="submit"
                        class="news-search-btn"
                    >
                        Search
                    </button>

                </form>

                <p class="search-hint">
                    Search by keywords, article title, or topic.
                </p>

            </div>


            <?php if ($newsSearch !== ''): ?>

                <div class="search-results">

                    <div class="search-results-title">
                        Search results for:
                        <?php echo h($newsSearch); ?>
                    </div>

                    <?php if (empty($searchResults)): ?>

                        <div class="no-search-results">
                            No matching news was found.
                        </div>

                    <?php else: ?>

                        <div class="other-news-grid">

                            <?php foreach ($searchResults as $item): ?>

                                <?php
                                $searchHref =
                                    !empty($item['slug'])
                                        ? '/news/' .
                                          rawurlencode($item['slug'])
                                        : '/news/id/' .
                                          rawurlencode($item['id'] ?? '');
                                ?>

                                <a
                                    class="other-news-item"
                                    href="<?php echo h($searchHref); ?>"
                                >

                                    <img
                                        src="<?php echo h(
                                            $item['image_url'] ??
                                            'https://via.placeholder.com/88x66'
                                        ); ?>"
                                        alt="<?php echo h(
                                            $item['title'] ??
                                            'News Update'
                                        ); ?>"
                                        loading="lazy"
                                    >

                                    <span class="on-title">
                                        <?php echo h(
                                            $item['title'] ??
                                            'News Update'
                                        ); ?>
                                    </span>

                                    <span class="on-arrow">
                                        ❯
                                    </span>

                                </a>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                </div>

            <?php endif; ?>


            <?php if (!empty($otherNews)): ?>

                <div
                    class="other-news-grid"
                    style="margin-top:18px;"
                >

                    <?php foreach ($otherNews as $item): ?>

                        <?php
                        $otherHref =
                            !empty($item['slug'])
                                ? '/news/' .
                                  rawurlencode($item['slug'])
                                : '/news/id/' .
                                  rawurlencode($item['id'] ?? '');
                        ?>

                        <a
                            class="other-news-item"
                            href="<?php echo h($otherHref); ?>"
                        >

                            <img
                                src="<?php echo h(
                                    $item['image_url'] ??
                                    'https://via.placeholder.com/88x66'
                                ); ?>"
                                alt="<?php echo h(
                                    $item['title'] ??
                                    'News Update'
                                ); ?>"
                                loading="lazy"
                            >

                            <span class="on-title">
                                <?php echo h(
                                    $item['title'] ??
                                    'News Update'
                                ); ?>
                            </span>

                            <span class="on-arrow">
                                ❯
                            </span>

                        </a>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>


    </div>


<?php endif; ?>

</div>


<!-- ========================================================
     FOOTER
========================================================= -->

<footer class="footer">

    <div class="footer-grid">


        <!-- ABOUT -->

        <div class="footer-col">

            <p class="footer-about">

                We empower Nigerian students with
                admission updates, CBT preparation,
                tutorials, past questions in PDF,
                and premium educational support.

            </p>

        </div>


        <!-- QUICK LINKS -->

        <div class="footer-col">

            <h4>
                Quick Links
            </h4>


            <ul class="footer-links-list">

                <li>
                    <a href="/index.php">
                        Home
                    </a>
                </li>
                <li><a href="/about-us.php">About Us</a></li>


                <li>
                    <a
                        href="https://elearning.flexieduconsult.com.ng"
                        target="_blank"
                        rel="noopener"
                    >
                        WhatsApp Masterclass (E-Learning)
                    </a>
                </li>


                <li>
                    <a href="/syllabus.php">
                        Access the JAMB/WAEC syllabus
                    </a>
                </li>


                <li>
                    <a href="/brochure.php">
                        Access JAMB Brochure
                    </a>
                </li>


                <li>
                    <a href="/videos.php">
                        Video Lessons
                    </a>
                </li>


                <li>
                    <a href="/pdf.php">
                        Past Questions & PDFs
                    </a>
                </li>


                <li>
                    <a href="/cbt.php">
                        CBT Simulator
                    </a>
                </li>


                <li>
                    <a href="/groups.php">
                        Classroom
                    </a>
                </li>


                <li>
                    <a href="/location.php">
                        Tutorial Centres
                    </a>
                </li>

            </ul>

        </div>


        <!-- SUPPORT -->

        <div class="footer-col">

            <h4>
                Support & Community
            </h4>


            <div class="contact-group">

                <a
                    href="https://whatsapp.com/channel/0029Vb6Lhoc3rZZW8SRooE3u"
                    target="_blank"
                    rel="noopener"
                    class="whatsapp-channel-link"
                >
                    Join our WhatsApp Channel
                </a>

            </div>


            <div class="contact-group">

                <h5>
                    Contact Us
                </h5>


                <a href="tel:+2349034159839">
                    (+234) 903 415 9839
                </a>


                <a href="tel:+2347033855206">
                    (+234) 703 385 5206
                </a>

            </div>


            <div class="contact-group">

                <h5>
                    Email Us
                </h5>


                <a href="mailto:support@flexieduconsult.com.ng">
                    support@flexieduconsult.com.ng
                </a>


                <a href="mailto:info@flexieduconsult.com.ng">
                    info@flexieduconsult.com.ng
                </a>

            </div>


            <!-- NEWS SUBSCRIPTION -->

            <div class="news-subscribe">

                <h5>
                    Subscribe to Our News
                </h5>

                <p>
                    Get an email when we publish a new news update.
                </p>

                <form
                    class="news-subscribe-form"
                    id="news-subscribe-form"
                >

                    <input
                        type="email"
                        id="news-subscribe-email"
                        placeholder="Your email address"
                        aria-label="Email address"
                        required
                        autocomplete="email"
                    >

                    <button
                        type="submit"
                        class="news-subscribe-btn"
                        id="news-subscribe-btn"
                    >
                        Subscribe
                    </button>

                </form>

                <div
                    id="subscription-message"
                    class="subscription-message"
                    aria-live="polite"
                ></div>

            </div>

        </div>


        <!-- SOCIAL -->

        <div class="footer-col social-links">

            <h4>
                Follow Us
            </h4>


            <ul class="footer-links-list">

                <li>

                    <a
                        href="https://www.facebook.com/profile.php?id=61589793118693"
                        target="_blank"
                        rel="noopener"
                    >
                        Facebook @flexieduconsult
                    </a>

                </li>


                <li>

                    <a
                        href="https://instagram.com/flexieduconsult2000"
                        target="_blank"
                        rel="noopener"
                    >
                        Instagram @flexieduconsult2000
                    </a>

                </li>


                <li>

                    <a
                        href="https://www.tiktok.com/@flexieduconsult"
                        target="_blank"
                        rel="noopener"
                    >
                        TikTok @flexieduconsult
                    </a>

                </li>

            </ul>

        </div>


    </div>


    <div class="footer-bottom">

        &copy;

        <span id="current-year"></span>

        Flexi Educational Consult.
        All Rights Reserved.

    </div>

</footer>


<!-- ========================================================
     TOASTIFY
========================================================= -->

<script
    type="text/javascript"
    src="https://cdn.jsdelivr.net/npm/toastify-js"
></script>


<!-- ========================================================
     FIREBASE / COMMENTS / OTHER NEWS
========================================================= -->

<script type="module">

import {
    initializeApp
}
from
"https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";


import {
    getFirestore,
    collection,
    addDoc,
    getDocs,
    query,
    orderBy,
    serverTimestamp
}
from
"https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";


// ==========================================================
// FIREBASE
// ==========================================================

const firebaseConfig = {

    apiKey:
        "AIzaSyA0bM6pk1T1peGSS7quVfPEMOMuplnNRNM",

    authDomain:
        "waec2026jamb2027.firebaseapp.com",

    projectId:
        "waec2026jamb2027"

};


const app =
    initializeApp(
        firebaseConfig
    );


const db =
    getFirestore(
        app
    );


// ==========================================================
// CURRENT ARTICLE ID
// ==========================================================

const currentArticleId =
    <?php

    echo json_encode(
        $article['id'] ?? ''
    );

    ?>;


// ==========================================================
// SUPABASE REQUEST HELPER
// Used by the public news subscription form.
// The publishable key is safe for browser use; no service-role
// key is exposed here.
// ==========================================================

const SUPABASE_URL =
    "https://ryvauylmymcvbvvlaceb.supabase.co";

const SUPABASE_KEY =
    "sb_publishable_zF84MIhSPOZ3MXth_LLqDA_yQ4pIvp6";


async function supabaseRequest(
    path,
    options = {}
) {

    const response =
        await fetch(
            SUPABASE_URL + path,
            {
                ...options,

                headers: {
                    "apikey": SUPABASE_KEY,
                    "Authorization":
                        "Bearer " + SUPABASE_KEY,
                    "Accept": "application/json",
                    ...(options.headers || {})
                }
            }
        );


    if (!response.ok) {

        const errorText =
            await response.text();

        const error =
            new Error(
                errorText ||
                ("Supabase request failed (" +
                 response.status +
                 ")")
            );

        error.status =
            response.status;

        throw error;

    }


    if (response.status === 204) {
        return null;
    }


    const responseText =
        await response.text();

    return responseText
        ? JSON.parse(responseText)
        : null;
}


// ==========================================================
// SAFE HTML ESCAPE FOR CLIENT-SIDE DATA
// ==========================================================

function escapeHtml(str) {

    if (!str) return '';

    return String(str)

        .replace(
            /&/g,
            '&amp;'
        )

        .replace(
            /</g,
            '&lt;'
        )

        .replace(
            />/g,
            '&gt;'
        )

        .replace(
            /"/g,
            '&quot;'
        )

        .replace(
            /'/g,
            '&#039;'
        );

}


// ==========================================================
// SHARE ARTICLE
// ==========================================================

window.shareArticle = () => {

    if (
        navigator.share
    ) {

        navigator.share({

            title:
                document
                    .getElementById(
                        'news-title'
                    )
                    ?.innerText
                ||
                'News',

            url:
                window.location.href

        })
        .catch(
            () => {}
        );


    } else {

        if (
            navigator.clipboard
        ) {

            navigator.clipboard
                .writeText(
                    window.location.href
                );

        }


        if (
            typeof Toastify !==
            'undefined'
        ) {

            Toastify({

                text:
                    "Link copied to clipboard!",

                duration:
                    3000,

                gravity:
                    "top",

                position:
                    "right",

                style: {

                    background:
                        "#2E8B57"

                }

            }).showToast();

        }

    }

};


// ==========================================================
// LOAD COMMENTS
// ==========================================================

async function loadComments() {

    if (!currentArticleId)
        return;


    const cList =
        document.getElementById(
            'comments-list'
        );


    if (!cList)
        return;


    try {

        const q =
            query(

                collection(
                    db,
                    "news",
                    currentArticleId,
                    "comments"
                ),

                orderBy(
                    "timestamp",
                    "desc"
                )

            );


        const snap =
            await getDocs(
                q
            );


        if (!snap.empty) {

            cList.innerHTML =
                "";


            snap.forEach(
                d => {

                    const c =
                        d.data();


                    const date =
                        c.timestamp
                            ?
                            c.timestamp
                                .toDate()
                                .toLocaleString()
                            :
                            "Just now";


                    cList.innerHTML += `

                        <div class="comment-box">

                            <div class="comment-name">

                                ${escapeHtml(
                                    c.name
                                )}

                            </div>


                            <div class="comment-text">

                                ${escapeHtml(
                                    c.text
                                )}

                            </div>


                            <div class="comment-date">

                                ${escapeHtml(
                                    date
                                )}

                            </div>

                        </div>

                    `;

                }
            );

        }

    } catch (e) {

        console.error(
            "Error loading comments:",
            e
        );

    }

}


// ==========================================================
// POST COMMENT
// ==========================================================

window.postComment =
    async () => {

        const name =
            document
                .getElementById(
                    'comm-name'
                )
                .value
                .trim();


        const text =
            document
                .getElementById(
                    'comm-text'
                )
                .value
                .trim();


        const btn =
            document.getElementById(
                'post-comm-btn'
            );


        if (
            !name ||
            !text
        ) {

            alert(
                "Please fill both fields"
            );

            return;

        }


        if (!currentArticleId) {

            alert(
                "This article cannot receive comments."
            );

            return;

        }


        btn.disabled =
            true;


        btn.innerText =
            "Posting...";


        try {

            await addDoc(

                collection(
                    db,
                    "news",
                    currentArticleId,
                    "comments"
                ),

                {

                    name:
                        name,

                    text:
                        text,

                    timestamp:
                        serverTimestamp()

                }

            );


            if (
                typeof Toastify !==
                'undefined'
            ) {

                Toastify({

                    text:
                        "Comment posted!",

                    style: {

                        background:
                            "#2E8B57"

                    }

                }).showToast();

            }


            document
                .getElementById(
                    'comm-text'
                )
                .value =
                "";


            loadComments();


        } catch (e) {

            console.error(
                e
            );


            alert(
                "Error posting comment."
            );


        } finally {

            btn.disabled =
                false;


            btn.innerText =
                "Post Comment";

        }

    };


// ==========================================================
// NEWS SUBSCRIPTION
// ==========================================================

const subscribeForm =
    document.getElementById(
        "news-subscribe-form"
    );

if (subscribeForm) {

    subscribeForm.addEventListener(
        "submit",
        async function(event) {

            event.preventDefault();

            const emailInput =
                document.getElementById(
                    "news-subscribe-email"
                );

            const button =
                document.getElementById(
                    "news-subscribe-btn"
                );

            const message =
                document.getElementById(
                    "subscription-message"
                );

            if (!emailInput ||
                !button ||
                !message) {
                return;
            }

            const email =
                emailInput.value.trim().toLowerCase();

            if (!email) {
                return;
            }

            button.disabled = true;
            button.textContent = "Subscribing...";
            message.textContent = "";
            message.className =
                "subscription-message";

            try {

                const rows =
                    await supabaseRequest(
                        "/rest/v1/news_subscribers",
                        {
                            method: "POST",
                            headers: {
                                "Content-Type":
                                    "application/json",
                                "Prefer":
                                    "return=minimal"
                            },
                            body: JSON.stringify({
                                email: email,
                                active: true
                            })
                        }
                    );

                message.textContent =
                    "You're subscribed! You'll receive new news updates by email.";

                message.className =
                    "subscription-message success";

                emailInput.value = "";

            } catch (error) {

                console.error(
                    "Subscription error:",
                    error
                );

                if (
                    error.status === 409 ||
                    String(error.message || "")
                        .includes("409") ||
                    String(error.message || "")
                        .toLowerCase()
                        .includes("duplicate")
                ) {

                    message.textContent =
                        "This email is already subscribed.";

                } else {

                    message.textContent =
                        "We couldn't complete your subscription. Please try again.";

                }

                message.className =
                    "subscription-message error";

            } finally {

                button.disabled = false;
                button.textContent = "Subscribe";

            }

        }
    );
}


// ==========================================================
// CURRENT YEAR
// ==========================================================

const yearElement =
    document.getElementById(
        'current-year'
    );


if (yearElement) {

    yearElement.textContent =
        new Date()
            .getFullYear();

}


// ==========================================================
// INTERACTIVE CONTENT
// ==========================================================

if (
    currentArticleId
) {

    loadComments();

}

</script>


    <script src="/assets/js/disable-copy-paste.js" defer></script>

<link rel="stylesheet" href="/assets/css/christmas-theme.css">
<script src="/assets/js/christmas-theme.js" defer></script>
</body>
</html>
