<?php
// ============================================================
// FLEXI EDUCATIONAL CONSULT
// HOMEPAGE - SERVER RENDERED VERSION
//
// SERVER-SIDE CONTENT:
//   - News Updates       -> Supabase
//   - System Message     -> Firestore
//   - Motivational Quotes-> Firestore
//
// CLIENT-SIDE JAVASCRIPT:
//   - Firebase Auth
//   - Menu
//   - Image slider
//   - Quote animation
//   - Testimonials
//   - Contact form
//   - Support widget
//   - Copy/paste protection
//
// IMPORTANT:
// No Firebase service-account private key is stored in this file.
// Firestore public reads are performed through the Firestore REST API.
// ============================================================


// ============================================================
// HELPER: Escape HTML safely
// ============================================================
function esc($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}


// ============================================================
// HELPER: Convert Firestore typed value to normal PHP value
// ============================================================
function firestoreValueToPhp($value)
{
    if (!is_array($value)) {
        return $value;
    }

    if (array_key_exists('stringValue', $value)) {
        return $value['stringValue'];
    }

    if (array_key_exists('integerValue', $value)) {
        return (int)$value['integerValue'];
    }

    if (array_key_exists('doubleValue', $value)) {
        return (float)$value['doubleValue'];
    }

    if (array_key_exists('booleanValue', $value)) {
        return (bool)$value['booleanValue'];
    }

    if (array_key_exists('timestampValue', $value)) {
        return $value['timestampValue'];
    }

    if (array_key_exists('nullValue', $value)) {
        return null;
    }

    if (array_key_exists('referenceValue', $value)) {
        return $value['referenceValue'];
    }

    if (array_key_exists('bytesValue', $value)) {
        return $value['bytesValue'];
    }

    if (array_key_exists('arrayValue', $value)) {
        $items = $value['arrayValue']['values'] ?? [];
        $result = [];

        foreach ($items as $item) {
            $result[] = firestoreValueToPhp($item);
        }

        return $result;
    }

    if (array_key_exists('mapValue', $value)) {
        $fields = $value['mapValue']['fields'] ?? [];
        $result = [];

        foreach ($fields as $key => $item) {
            $result[$key] = firestoreValueToPhp($item);
        }

        return $result;
    }

    return null;
}


// ============================================================
// HELPER: Convert Firestore document fields
// ============================================================
function firestoreDocumentToPhp($document)
{
    $fields = $document['fields'] ?? [];
    $result = [];

    foreach ($fields as $key => $value) {
        $result[$key] = firestoreValueToPhp($value);
    }

    return $result;
}


// ============================================================
// HELPER: Get timestamp from Firestore value
// ============================================================
function firestoreTimestampToUnix($value)
{
    if (!$value) {
        return 0;
    }

    if (is_numeric($value)) {
        return (int)$value;
    }

    $timestamp = strtotime((string)$value);

    return $timestamp !== false ? $timestamp : 0;
}


// ============================================================
// FIRESTORE CONFIGURATION
// ============================================================
$firestoreProjectId = "waec2026jamb2027";

$firestoreBaseUrl =
    "https://firestore.googleapis.com/v1/projects/"
    . rawurlencode($firestoreProjectId)
    . "/databases/(default)/documents/";


// ============================================================
// HELPER: GET Firestore collection
// ============================================================
function fetchFirestoreCollection($collectionName, $baseUrl)
{
    $url = $baseUrl . rawurlencode($collectionName);

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' =>
                "Accept: application/json\r\n" .
                "Content-Type: application/json\r\n",
            'timeout' => 10,
            'ignore_errors' => true
        ]
    ]);

    $response = @file_get_contents(
        $url,
        false,
        $context
    );

    if ($response === false) {
        return [];
    }

    $decoded = json_decode($response, true);

    if (!is_array($decoded)) {
        return [];
    }

    if (!isset($decoded['documents']) || !is_array($decoded['documents'])) {
        return [];
    }

    $documents = [];

    foreach ($decoded['documents'] as $document) {
        $documents[] = firestoreDocumentToPhp($document);
    }

    return $documents;
}


// ============================================================
// SERVER-SIDE: FETCH LATEST SYSTEM MESSAGE
// ============================================================
$serverAnnouncement = null;

$announcementDocuments = fetchFirestoreCollection(
    "announcements",
    $firestoreBaseUrl
);

if (!empty($announcementDocuments)) {

    usort(
        $announcementDocuments,
        function ($a, $b) {
            $aTime = firestoreTimestampToUnix(
                $a['createdAt'] ?? null
            );

            $bTime = firestoreTimestampToUnix(
                $b['createdAt'] ?? null
            );

            return $bTime <=> $aTime;
        }
    );

    $latestAnnouncement = $announcementDocuments[0];

    $announcementTitle =
        trim((string)($latestAnnouncement['title'] ?? ''));

    $announcementContent =
        trim((string)($latestAnnouncement['content'] ?? ''));

    $announcementTimestamp =
        firestoreTimestampToUnix(
            $latestAnnouncement['createdAt'] ?? null
        );

    if (
        $announcementTitle !== '' ||
        $announcementContent !== ''
    ) {
        $serverAnnouncement = [
            'title' => $announcementTitle,
            'content' => $announcementContent,
            'timestamp' => $announcementTimestamp,
            'newsLink' => trim((string)($latestAnnouncement['newsLink'] ?? ''))
        ];
    }
}


// ============================================================
// SERVER-SIDE: BUILD COMPLETE SYSTEM UPDATE HTML
// ============================================================
// The complete ticker markup is assembled here on the server.
// JavaScript does not fetch, create, or inject the announcement.
$serverSystemTickerHtml = '';

if ($serverAnnouncement) {

    $announcementTitleHtml = '';
    $announcementContentHtml = '';
    $announcementDateHtml = '';

    if ($serverAnnouncement['title'] !== '') {
        $announcementTitleHtml =
            '<span class="system-ticker-title">' .
            esc($serverAnnouncement['title']) .
            '</span>';
    }

    if ($serverAnnouncement['content'] !== '') {
        $announcementContentHtml =
            '<span class="system-ticker-content">' .
            esc($serverAnnouncement['content']) .
            '</span>';
    }

    if (!empty($serverAnnouncement['timestamp'])) {
        $announcementDateHtml =
            '<span class="system-ticker-date">' .
            'Posted: ' .
            esc(date('j M Y', $serverAnnouncement['timestamp'])) .
            '</span>';
    }

    $announcementLinkStart = '';
    $announcementLinkEnd = '';

    if (!empty($serverAnnouncement['newsLink'])) {
        $announcementLinkStart =
            '<a class="system-ticker-link" href="' .
            esc($serverAnnouncement['newsLink']) .
            '">';

        $announcementLinkEnd = '</a>';
    }

    $serverSystemTickerItem =
        '<span class="system-ticker-item">' .
        $announcementLinkStart .
        $announcementTitleHtml .
        $announcementContentHtml .
        $announcementDateHtml .
        $announcementLinkEnd .
        '</span>';

    // Duplicate item keeps the original continuous ticker structure.
    $serverSystemTickerDuplicateItem =
        '<span class="system-ticker-item">' .
        $announcementLinkStart .
        $announcementTitleHtml .
        $announcementContentHtml .
        $announcementLinkEnd .
        '</span>';

    $serverSystemTickerHtml =
        '<div class="system-ticker" role="status" aria-label="System Update">' .
            '<div class="system-ticker-label">SYSTEM UPDATE</div>' .
            '<div class="system-ticker-window">' .
                '<div class="system-ticker-track">' .
                    $serverSystemTickerItem .
                    $serverSystemTickerDuplicateItem .
                '</div>' .
            '</div>' .
        '</div>';
}


// ============================================================
// SERVER-SIDE: FETCH MOTIVATIONAL QUOTES
// ============================================================
$serverQuotes = [];

$quoteDocuments = fetchFirestoreCollection(
    "quotes",
    $firestoreBaseUrl
);

if (!empty($quoteDocuments)) {

    usort(
        $quoteDocuments,
        function ($a, $b) {
            $aTime = firestoreTimestampToUnix(
                $a['createdAt'] ?? null
            );

            $bTime = firestoreTimestampToUnix(
                $b['createdAt'] ?? null
            );

            return $bTime <=> $aTime;
        }
    );

    foreach ($quoteDocuments as $quote) {

        $text = trim(
            (string)($quote['text'] ?? '')
        );

        $author = trim(
            (string)($quote['author'] ?? '')
        );

        if ($text === '') {
            continue;
        }

        $serverQuotes[] = [
            'text' => $text,
            'author' => $author,
            'bgImage' => trim(
                (string)($quote['bgImage'] ?? '')
            ),
            'textColor' => trim(
                (string)($quote['textColor'] ?? '#ffffff')
            ),
            'authorColor' => trim(
                (string)($quote['authorColor'] ?? '#f1f5f9')
            )
        ];
    }
}


// ============================================================
// SERVER-SIDE: FETCH NEWS + PAGINATION FROM SUPABASE
// ============================================================
$supabaseUrl = "https://ryvauylmymcvbvvlaceb.supabase.co";

$supabaseKey =
    "sb_publishable_zF84MIhSPOZ3MXth_LLqDA_yQ4pIvp6";

$newsApiUrl =
    $supabaseUrl .
    "/rest/v1/news" .
    "?select=id,title,image_url,slug,timestamp" .
    "&order=timestamp.desc";

$perPage = 10;

$currentPage =
    isset($_GET['page'])
        ? max(1, (int)$_GET['page'])
        : 1;

$allNews = [];

$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' =>
            "apikey: {$supabaseKey}\r\n" .
            "Authorization: Bearer {$supabaseKey}\r\n" .
            "Accept: application/json\r\n",
        'timeout' => 10,
        'ignore_errors' => true
    ]
]);

$response = @file_get_contents(
    $newsApiUrl,
    false,
    $context
);

if ($response !== false) {

    $data = json_decode(
        $response,
        true
    );

    if (is_array($data)) {

        foreach ($data as $row) {

            $timestamp =
                !empty($row['timestamp'])
                    ? strtotime($row['timestamp'])
                    : 0;

            $allNews[] = [
                'id' =>
                    $row['id'] ?? '',

                'title' =>
                    $row['title'] ?? 'News Update',

                'imageUrl' =>
                    $row['image_url']
                    ?? 'https://via.placeholder.com/88x66',

                'slug' =>
                    $row['slug'] ?? '',

                'timestamp' =>
                    $timestamp
            ];
        }
    }
}


// ============================================================
// SORT NEWS NEWEST FIRST
// ============================================================
usort(
    $allNews,
    function ($a, $b) {
        return $b['timestamp']
            <=> $a['timestamp'];
    }
);


// ============================================================
// NEWS PAGINATION
// ============================================================
$totalItems = count($allNews);

$totalPages = max(
    1,
    (int)ceil($totalItems / $perPage)
);

$currentPage = min(
    $currentPage,
    $totalPages
);

$offset =
    ($currentPage - 1)
    * $perPage;

$newsForPage =
    array_slice(
        $allNews,
        $offset,
        $perPage
    );


// ============================================================
// BUILD NEWS TABLE HTML
// ============================================================
$serverNewsHtml = '';

if (empty($newsForPage)) {

    $serverNewsHtml =
        '<tr>' .
        '<td colspan="3" style="' .
        'padding:15px;' .
        'color:#555;' .
        'font-size:14px;' .
        '">' .
        'No news updates available at the moment.' .
        '</td>' .
        '</tr>';

} else {

    foreach ($newsForPage as $item) {

        $targetUrl =
            $item['slug']
                ? "/news/" .
                    rawurlencode(
                        $item['slug']
                    )
                : "/news/id/" .
                    rawurlencode(
                        $item['id']
                    );

        $safeUrl =
            htmlspecialchars(
                $targetUrl,
                ENT_QUOTES,
                'UTF-8'
            );

        $safeImage =
            esc($item['imageUrl']);

        $safeTitle =
            esc($item['title']);

        $serverNewsHtml .=
            '<tr onclick="window.location.href=\'' .
            $safeUrl .
            '\'">';

        $serverNewsHtml .=
            '<td style="width:88px;">' .
            '<img src="' .
            $safeImage .
            '" alt="' .
            $safeTitle .
            '" class="td-img" loading="lazy">' .
            '</td>';

        $serverNewsHtml .=
            '<td class="td-title">' .
            $safeTitle .
            '</td>';

        $serverNewsHtml .=
            '<td class="td-arrow">' .
            '<svg class="svg-arrow" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' .
            '<path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>' .
            '</svg>' .
            '</td>';

        $serverNewsHtml .=
            '</tr>';
    }
}


// ============================================================
// BUILD SERVER-SIDE PAGINATION
// ============================================================
function buildPagination(
    $currentPage,
    $totalPages
) {

    if ($totalPages <= 1) {
        return '';
    }

    $html =
        '<div class="pagination-bar" ' .
        'id="pagination-controls">';

    // Previous
    if ($currentPage > 1) {

        $html .=
            '<a href="?page=' .
            ($currentPage - 1) .
            '" class="pg-btn" ' .
            'aria-label="Previous page"><svg class="pagination-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>';

    } else {

        $html .=
            '<span class="pg-btn" ' .
            'style="opacity:0.4;cursor:default;">' .
            '<svg class="pagination-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>' .
            '</span>';
    }


    // Page range
    $range = 2;

    $start =
        max(
            1,
            $currentPage - $range
        );

    $end =
        min(
            $totalPages,
            $currentPage + $range
        );


    // First page
    if ($start > 1) {

        $html .=
            '<a href="?page=1" ' .
            'class="pg-btn">1</a>';

        if ($start > 2) {

            $html .=
                '<span class="pg-btn" ' .
                'style="cursor:default;">…</span>';
        }
    }


    // Page numbers
    for (
        $i = $start;
        $i <= $end;
        $i++
    ) {

        if ($i == $currentPage) {

            $html .=
                '<span class="pg-btn pg-active">' .
                $i .
                '</span>';

        } else {

            $html .=
                '<a href="?page=' .
                $i .
                '" class="pg-btn">' .
                $i .
                '</a>';
        }
    }


    // Last page
    if ($end < $totalPages) {

        if ($end < $totalPages - 1) {

            $html .=
                '<span class="pg-btn" ' .
                'style="cursor:default;">…</span>';
        }

        $html .=
            '<a href="?page=' .
            $totalPages .
            '" class="pg-btn">' .
            $totalPages .
            '</a>';
    }


    // Next
    if ($currentPage < $totalPages) {

        $html .=
            '<a href="?page=' .
            ($currentPage + 1) .
            '" class="pg-btn" ' .
            'aria-label="Next page"><svg class="pagination-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>';

    } else {

        $html .=
            '<span class="pg-btn" ' .
            'style="opacity:0.4;cursor:default;">' .
            '<svg class="pagination-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>' .
            '</span>';
    }


    $html .= '</div>';

    return $html;
}


$paginationHtml =
    buildPagination(
        $currentPage,
        $totalPages
    );


// ============================================================
// SERVER-SIDE QUOTE HTML
// ============================================================
$serverQuoteHtml = '';

if (!empty($serverQuotes)) {

    foreach (
        $serverQuotes as $index => $quote
    ) {

        $activeClass =
            $index === 0
                ? ' active'
                : '';

        $bgStyle = '';

        if ($quote['bgImage'] !== '') {

            $bgStyle =
                "background-image:url('" .
                esc($quote['bgImage']) .
                "');";
        }

        $textColor =
            esc($quote['textColor']);

        $authorColor =
            esc($quote['authorColor']);

        $serverQuoteHtml .=
            '<div class="quote-slide' .
            $activeClass .
            '" style="' .
            $bgStyle .
            '">';

        $serverQuoteHtml .=
            '<div class="quote-content-box">';

        $serverQuoteHtml .=
            '<blockquote style="color:' .
            $textColor .
            ';">"' .
            esc($quote['text']) .
            '"</blockquote>';

        if ($quote['author'] !== '') {

            $serverQuoteHtml .=
                '<cite style="color:' .
                $authorColor .
                ';">— ' .
                esc($quote['author']) .
                '</cite>';
        }

        $serverQuoteHtml .=
            '</div>';

        $serverQuoteHtml .=
            '</div>';
    }
}


// ============================================================
// SERVER-SIDE QUOTE DOTS
// ============================================================
$serverQuoteDotsHtml = '';

if (count($serverQuotes) > 0) {

    foreach (
        $serverQuotes as $index => $quote
    ) {

        $activeClass =
            $index === 0
                ? ' active-dot'
                : '';

        $serverQuoteDotsHtml .=
            '<span class="dot' .
            $activeClass .
            '"></span>';
    }
}


// ============================================================
// SERVER-SIDE CURRENT YEAR
// ============================================================
$currentYear = date('Y');

// ============================================================
// FLEXI APP DOWNLOAD BANNER
// Uploaded artwork measured: 1536 x 445 px.
// Replace this path with the final hosted image URL when the
// banner is uploaded to your image host.
// ============================================================
$appDownloadImageUrl = '/assets/flexi-app-download-banner.jpg';
$appDownloadTargetUrl = '/download-app.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <script
        async
        src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9836330764964180"
        crossorigin="anonymous">
    </script>

    <link
        rel="icon"
        type="image/png"
        sizes="32x32"
        href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">

    <link
        rel="icon"
        type="image/png"
        sizes="16x16"
        href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">

    <link
        rel="apple-touch-icon"
        sizes="180x180"
        href="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="Flexi Educational Consult (Flexi Tutors) is an online CBT exam practice portal for JAMB, WAEC, NECO, and JUPEB.">

    <meta
        name="keywords"
        content="flexieduconsult, Flexi Educational Consult, Flexi Tutors, JAMB, WAEC, NECO, Flexi, CBT, jamb tutorials, waec tutorials, ssce tutorials, tutorials in shomolu, tutorials in bariga">


    <meta
        property="og:title"
        content="Flexi Tutors | JAMB, WAEC & CBT Prep Nigeria">

    <meta
        property="og:description"
        content="Flexi Educational Consult (Flexi Tutors) is an online CBT exam practice portal for JAMB, WAEC, NECO, and JUPEB.">

    <meta
        property="og:image"
        content="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">

    <meta
        property="og:url"
        content="https://www.flexieduconsult.com.ng/">

    <meta
        property="og:type"
        content="website">


    <meta
        name="twitter:card"
        content="summary_large_image">

    <meta
        name="twitter:title"
        content="Flexi Tutors | JAMB, WAEC & CBT Prep Nigeria">

    <meta
        name="twitter:description"
        content="Flexi Educational Consult (Flexi Tutors) is an online CBT exam practice portal for JAMB, WAEC, NECO, and JUPEB.">

    <meta
        name="twitter:image"
        content="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg">


    <link
        rel="canonical"
        href="https://www.flexieduconsult.com.ng/<?php
            echo $currentPage > 1
                ? '?page=' . $currentPage
                : '';
        ?>" />


    <title>
        Flexi Tutors | JAMB, WAEC & CBT Prep Nigeria<?php
        echo $currentPage > 1
            ? ' - Page ' . $currentPage
            : '';
        ?>
    </title>


    <link
        rel="stylesheet"
        type="text/css"
        href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">


    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "EducationalOrganization",
      "@id": "https://www.flexieduconsult.com.ng/#organization",
      "name": "Flexi Educational Consult",
      "alternateName": "Flexi Tutors",
      "url": "https://www.flexieduconsult.com.ng",
      "logo": "https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg",
      "image": "https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg",
      "description": "Educational platform and tutoring provider in Nigeria offering UTME/JAMB CBT preparation, WAEC/NECO tutorials, and computer-based test assessments.",
      "address": {
        "@type": "PostalAddress",
        "addressCountry": "NG"
      },
      "areaServed": "NG",
      "sameAs": [
        "https://www.facebook.com/share/1HgB8GWwZ1/",
        "https://www.linkedin.com/company/flexi-educational-consult"
      ],
      "knowsAbout": [
        "UTME/JAMB Examination Preparation",
        "WAEC & NECO Secondary School Examinations",
        "Computer-Based Testing (CBT) Assessments",
        "Academic Tutoring"
      ]
    }
    </script>


<style>

    :root {
        --blue: #003366;
        --green: #2E8B57;
        --yellow: #FFD700;
        --bg: #f4f7f6;
        --radius: 12px;
        --shadow: 0 4px 18px rgba(0,0,0,0.06);
    }


    * {
        box-sizing: border-box;
        -webkit-user-select: text;
        -moz-user-select: text;
        -ms-user-select: text;
        user-select: text;
        -webkit-touch-callout: default;
    }


    body {
        font-family:
            'Segoe UI',
            system-ui,
            -apple-system,
            sans-serif;

        background: var(--bg);

        margin: 0;
        padding: 0;

        color: #333;
    }


    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0,0,0,0);
        white-space: nowrap;
        border: 0;
    }


    header {
        background: var(--blue);
        color: white;

        height: 52px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        padding: 0 20px;

        border-bottom: 3px solid var(--green);

        position: sticky;
        top: 0;

        z-index: 1000;
    }


    .header-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }


    .logo-img {
        height: 34px;
        width: 34px;

        object-fit: contain;

        border-radius: 4px;
    }


    .brand-name {
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0.2px;
    }


    .container {
        max-width: 920px;
        margin: 24px auto;
        width: 94%;
    }


    #welcome-banner {
        margin-bottom: 16px;
        padding: 16px 18px;

        background: white;

        border-radius: var(--radius);

        box-shadow: var(--shadow);

        border-left: 5px solid var(--blue);

        display: none;

        animation: fadeIn .5s ease-in;
    }


    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-5px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }


    /* ========================================================
       SYSTEM MESSAGE / NEWS TICKER
       ======================================================== */

    .system-ticker {
        width: 100%;

        margin-bottom: 18px;

        background: #e8f5e9;

        color: #1b5e20;

        border-radius: var(--radius);

        border-left: 5px solid #2e7d32;

        box-shadow: var(--shadow);

        display: flex;

        align-items: stretch;

        overflow: hidden;
    }


    .system-ticker-label {
        flex: 0 0 auto;

        display: flex;
        align-items: center;

        padding: 0 14px;

        background: #c8e6c9;

        color: #1b5e20;

        font-size: 12px;

        font-weight: 800;

        letter-spacing: .5px;

        white-space: nowrap;

        z-index: 2;
    }


    .system-ticker-window {
        position: relative;

        overflow: hidden;

        flex: 1;

        min-width: 0;

        display: flex;

        align-items: center;

        height: 48px;
    }


    .system-ticker-track {
        display: inline-flex;

        align-items: center;

        white-space: nowrap;

        min-width: max-content;

        animation:
            systemTickerMove
            22s
            linear
            infinite;
    }


    .system-ticker-track:hover {
        animation-play-state: paused;
    }


    .system-ticker-item {
        display: inline-flex;

        align-items: center;

        font-size: 14px;

        padding-right: 80px;
    }


    .system-ticker-link {
        color: inherit;

        text-decoration: none;

        display: inline-flex;

        align-items: center;
    }


    .system-ticker-link:hover {
        text-decoration: underline;
    }


    .system-ticker-title {
        font-weight: 800;

        color: #2e7d32;

        margin-right: 8px;
    }


    .system-ticker-content {
        color: #1b5e20;
    }


    .system-ticker-date {
        color: #4b6f52;

        font-size: 12px;

        margin-left: 12px;
    }


    @keyframes systemTickerMove {

        0% {
            transform: translateX(100%);
        }

        100% {
            transform: translateX(-100%);
        }
    }


    .system-message-empty {
        margin-bottom: 16px;

        display: none;
    }


    /* ========================================================
       MAIN IMAGE SLIDER
       ======================================================== */

    .slider-container {
        position: relative;

        width: 100%;

        height: 140px;

        margin-bottom: 18px;

        border-radius: var(--radius);

        overflow: hidden;

        box-shadow: var(--shadow);

        background: #001f3f;
    }


    .slider-slide {
    position: absolute;
   width: 100%;
    height: 100%;
    opacity: 0;
    pointer-events: none;
   transition: opacity .6s ease;
}


    .slider-slide.active {
    opacity: 1;
    pointer-events: auto;
}


    .slider-slide img {
        width: 100%;
        height: 100%;

        object-fit: contain;

        background: #001f3f;
    }


    .slider-dots {
        position: absolute;

        bottom: 10px;

        width: 100%;

        text-align: center;
    }


    .dot {
        display: inline-block;

        width: 8px;
        height: 8px;

        border-radius: 50%;

        background: rgba(255,255,255,.45);

        margin: 0 4px;
    }


    .active-dot {
        background: white;
    }


    /* ========================================================
       SECTION HEADINGS
       ======================================================== */

    .section-heading {
        color: var(--blue);

        border-left: 5px solid var(--green);

        padding-left: 12px;

        font-size: 1.25rem;

        margin: 28px 0 14px;

        font-weight: 700;
    }


    /* ========================================================
       NEWS
       ======================================================== */

    .news-table {
        width: 100%;

        border-collapse: collapse;

        background: white;

        border-radius: var(--radius);

        overflow: hidden;

        box-shadow: var(--shadow);
    }


    .news-table tr {
        border-bottom: 1px solid #eee;

        cursor: pointer;

        transition: background 0.2s;
    }


    .news-table tr:last-child {
        border-bottom: none;
    }


    .news-table tr:hover {
        background: #f8faf9;
    }


    .news-table td {
        padding: 14px 16px;

        vertical-align: middle;
    }


    .td-img {
        width: 88px;
        height: 66px;

        object-fit: cover;

        border-radius: 8px;

        border: 1px solid #e5e5e5;

        display: block;

        background: #001f3f;
    }


    .td-title {
        font-size: 15px;

        font-weight: 600;

        color: var(--blue);

        line-height: 1.4;
    }


    .td-arrow {
        text-align: right;

        color: #aaa;

        width: 28px;

        font-size: 16px;
    }


    /* ========================================================
       PAGINATION
       ======================================================== */

    .pagination-bar {
        display: flex;

        justify-content: center;

        align-items: center;

        gap: 6px;

        margin: 22px 0;

        padding: 10px;

        background: white;

        border-radius: 30px;

        box-shadow: var(--shadow);

        flex-wrap: wrap;
    }


    .pg-btn {
        min-width: 36px;

        height: 36px;

        border: 1px solid #ddd;

        background: white;

        color: var(--blue);

        border-radius: 6px;

        cursor: pointer;

        font-weight: bold;

        font-size: 14px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        text-decoration: none;

        transition: all 0.2s;
    }


    .pg-btn:hover {
        background: #f0f4f8;

        border-color: var(--blue);
    }


    .pg-active {
        background: var(--blue) !important;

        color: white !important;

        border-color: var(--blue) !important;

        cursor: default;
    }


    /* ========================================================
       CARD
       ======================================================== */

    .card {
        background: white;

        padding: 24px 28px;

        border-radius: var(--radius);

        border-top: 5px solid var(--green);

        margin-top: 12px;

        box-shadow: var(--shadow);
    }


    .card h3 {
        margin: 0 0 16px 0;

        color: var(--blue);

        font-size: 1.15rem;
    }


    input,
    textarea {
        width: 100%;

        padding: 12px 14px;

        margin-bottom: 12px;

        border: 1px solid #ccc;

        border-radius: 8px;

        font-family: inherit;

        font-size: 14px;

        -webkit-user-select: text;

        user-select: text;
    }


    .btn-green {
        background: var(--green);

        color: white;

        border: none;

        padding: 14px;

        width: 100%;

        border-radius: 8px;

        font-weight: bold;

        cursor: pointer;

        font-size: 15px;
    }


    .btn-green:hover {
        opacity: 0.92;
    }


    /* ========================================================
       MENU
       ======================================================== */

    .menu-container {
        position: relative;
    }


    .menu-btn {
        width: 38px;
        height: 38px;

        cursor: pointer;

        background: rgba(255,255,255,.06);

        border: 1px solid rgba(255,255,255,.32);

        border-radius: 8px;

        display: flex;

        align-items: center;

        justify-content: center;

        color: white;

        transition: background .2s ease, transform .2s ease;
    }


    .menu-btn:hover {
        background: rgba(255,255,255,.14);
        transform: translateY(-1px);
    }


    .menu-svg {
        width: 21px;
        height: 21px;
        display: block;
    }


    .square-menu {
        display: none;

        position: absolute;

        top: 48px;
        right: 0;

        width: 300px;

        background: linear-gradient(145deg, #003366 0%, #075a55 52%, #2E8B57 100%);

        border: 2px solid var(--green);

        border-radius: 10px;

        z-index: 2000;

        box-shadow:
            0 12px 32px rgba(0,0,0,.35);

        overflow: hidden;
    }


    .square-menu.menu-open {
        display: block;
        animation: menuDrop .18s ease-out;
        transform-origin: top right;
    }


    @keyframes menuDrop {
        from {
            opacity: 0;
            transform: translateY(-6px) scale(.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }


    .square-menu a {
        display: flex;

        align-items: center;

        gap: 12px;

        padding: 13px 15px;

        color: white;

        text-decoration: none;

        font-size: 14px;

        border-bottom:
            1px solid rgba(255,255,255,.1);

        transition: background 0.15s, padding-left 0.15s;
    }


    .square-menu a:hover {
        background: rgba(255,255,255,0.12);
        padding-left: 19px;
    }


    .square-menu a:last-child {
        border-bottom: none;
    }


    .menu-icon {
        width: 21px;
        height: 21px;
        flex: 0 0 21px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,.96);
    }


    .menu-icon svg {
        width: 20px;
        height: 20px;
        display: block;
    }


    .menu-label {
        min-width: 0;
        line-height: 1.35;
    }


    /* ========================================================
       STUDY SUBMENU
       ======================================================== */

    .study-menu-toggle {
        width: 100%;
        min-height: 46px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 15px;
        color: white;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        border: 0;
        border-bottom: 1px solid rgba(255,255,255,.1);
        background: transparent;
        font-family: inherit;
        cursor: pointer;
        text-align: left;
        transition: background .15s ease, padding-left .15s ease;
    }

    .study-menu-toggle:hover {
        background: rgba(255,255,255,0.12);
        padding-left: 19px;
    }

    .study-menu-toggle .menu-icon {
        width: 21px;
        height: 21px;
        flex: 0 0 21px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,.96);
    }

    .study-menu-toggle .menu-icon svg {
        width: 20px;
        height: 20px;
        display: block;
    }

    .study-chevron {
        margin-left: auto;
        width: 17px;
        height: 17px;
        flex: 0 0 17px;
        transition: transform .2s ease;
    }

    .study-menu-toggle[aria-expanded="true"] .study-chevron {
        transform: rotate(180deg);
    }

    .study-submenu {
        display: none;
        margin: 0 8px 5px 34px;
        padding: 4px;
        border-left: 1px solid rgba(255,255,255,.20);
        background: rgba(0,0,0,.10);
        border-radius: 0 8px 8px 0;
    }

    .study-submenu.open {
        display: block;
    }

    .study-submenu a {
        min-height: 40px;
        padding: 9px 10px;
        font-size: 13px;
        font-weight: 500;
        border-bottom: 1px solid rgba(255,255,255,.08);
    }

    .study-submenu a:last-child {
        border-bottom: none;
    }

    .study-submenu .menu-icon {
        width: 18px;
        height: 18px;
        flex-basis: 18px;
    }

    .study-submenu .menu-icon svg {
        width: 18px;
        height: 18px;
    }


    /* ========================================================
       TESTIMONIALS
       ======================================================== */

    .testimonials-section {
        margin-top: 36px;

        margin-bottom: 28px;
    }


    .testimonials-heading {
        color: var(--blue);

        border-left: 5px solid var(--green);

        padding-left: 12px;

        margin-bottom: 14px;

        font-size: 1.25rem;

        font-weight: 700;
    }


    .testimonial-slider-container {
        position: relative;

        width: 100%;

        height: 150px;

        overflow: hidden;

        background: white;

        border-radius: var(--radius);

        box-shadow: var(--shadow);
    }


    .testimonial-slide {
        position: absolute;

        width: 100%;

        height: 100%;

        padding: 22px 24px;

        box-sizing: border-box;

        display: flex;

        flex-direction: column;

        justify-content: center;

        transition:
            transform 0.6s
            cubic-bezier(0.25,1,0.5,1);

        transform: translateX(100%);
    }


    .testimonial-slide.active {
        transform: translateX(0);
    }


    .testimonial-slide.exit {
        transform: translateX(-100%);
    }


    .student-info {
        display: flex;

        align-items: center;

        gap: 12px;

        margin-bottom: 10px;
    }


    .student-avatar {
        width: 42px;
        height: 42px;

        border-radius: 50%;

        background: #e1e7ec;

        color: var(--blue);

        display: flex;

        align-items: center;

        justify-content: center;

        font-weight: bold;

        font-size: 1rem;

        border: 2px solid var(--green);
    }


    .student-details h4 {
        margin: 0;

        color: var(--blue);

        font-size: 15px;

        font-weight: 600;
    }


    .student-details span {
        font-size: 12px;

        color: #666;
    }


    .testimonial-text {
        margin: 0;

        font-size: 14px;

        color: #4a5568;

        line-height: 1.55;

        font-style: italic;
    }


    /* ========================================================
       MOTIVATIONAL QUOTES
       ======================================================== */

    .quote-slider-container {
        position: relative;

        width: 100%;

        min-height: 180px;

        margin-bottom: 16px;

        border-radius: var(--radius);

        overflow: hidden;

        box-shadow: var(--shadow);

        background: #001f3f;
    }


    .quote-slide {
        position: absolute;

        top: 0;
        left: 0;

        width: 100%;
        height: 100%;

        opacity: 0;

        transition:
            opacity 0.8s ease-in-out;

        background-size: cover;

        background-position: center;

        background-repeat: no-repeat;

        display: flex;

        align-items: center;

        justify-content: center;
    }


    .quote-slide.active {
        opacity: 1;
    }


    .quote-content-box {
        padding: 24px 28px;

        width: 100%;

        text-shadow:
            0 1px 4px rgba(0,0,0,0.6);
    }


    .quote-content-box blockquote {
        margin: 0 0 10px 0;

        font-style: italic;

        font-size: 1.05rem;

        line-height: 1.45;
    }


    .quote-content-box cite {
        display: block;

        font-style: normal;

        font-weight: bold;

        font-size: 0.9rem;

        text-align: right;
    }


    /* ========================================================
       FOOTER
       ======================================================== */

    .footer {
        background:
            linear-gradient(
                135deg,
                #011627 0%,
                #032038 100%
            );

        color: #e2e8f0;

        padding: 60px 20px 30px;

        margin-top: 50px;

        border-top: 4px solid var(--green);

        font-size: 14px;
    }


    .footer-grid {
        display: grid;

        grid-template-columns:
            1.8fr
            1.2fr
            1.3fr
            1fr;

        gap: 35px;

        max-width: 1200px;

        margin: 0 auto;
    }


    .footer h4 {
        color: var(--yellow);

        font-size: 0.9rem;

        text-transform: uppercase;

        letter-spacing: 1.2px;

        margin: 0 0 16px 0;

        position: relative;

        padding-bottom: 6px;
    }


    .footer h4::after {
        content: '';

        position: absolute;

        left: 0;

        bottom: 0;

        width: 24px;

        height: 2px;

        background: var(--yellow);

        opacity: 0.7;

        border-radius: 2px;
    }


    .footer-about {
        line-height: 1.7;

        color: #94a3b8;

        margin: 0;
    }


    .footer-links-list {
        list-style: none;

        padding: 0;

        margin: 0;
    }


    .footer-links-list li {
        margin-bottom: 10px;
    }


    .footer a {
        color: #cbd5e0;

        text-decoration: none;

        transition: all 0.25s ease;
    }


    .footer-links-list a:hover {
        color: var(--yellow);

        transform: translateX(4px);

        display: inline-block;
    }


    .whatsapp-channel-link {
        color: #25D366 !important;

        font-weight: 600;

        display: inline-block;
    }


    .whatsapp-channel-link:hover {
        opacity: 0.85;

        transform: translateX(4px);
    }


    .contact-group {
        margin-bottom: 16px;
    }


    .contact-group h5 {
        color: #ffffff;

        font-size: 0.82rem;

        text-transform: uppercase;

        letter-spacing: 0.8px;

        margin: 0 0 6px 0;

        opacity: 0.9;
    }


    .contact-group a {
        display: block;

        color: #94a3b8;

        font-size: 0.88rem;

        margin-bottom: 4px;
    }


    .contact-group a:hover {
        color: #ffffff;
    }


    .footer-bottom {
        max-width: 1200px;

        margin: 40px auto 0;

        padding-top: 20px;

        border-top:
            1px solid rgba(255,255,255,0.08);

        text-align: center;

        font-size: 13px;

        color: #64748b;
    }


    /* ========================================================
       SUPPORT BUTTON
       ======================================================== */

    #support-btn:hover {
        transform: scale(1.1);
    }


    /* ========================================================
       APP DOWNLOAD CARD
       ======================================================== */

    .app-download-card {
        display: block;
        width: 100%;
        margin: 0 0 24px;
        border-radius: var(--radius);
        overflow: hidden;
        background: #10151c;
        box-shadow: var(--shadow);
        border: 1px solid rgba(0,0,0,.08);
        line-height: 0;
        text-decoration: none;
        transition: transform .2s ease, box-shadow .2s ease;
    }


    .app-download-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(0,0,0,.12);
    }


    .app-download-card img {
        display: block;
        width: 100%;
        height: auto;
        aspect-ratio: 1536 / 445;
        object-fit: cover;
    }


    /* ========================================================
       DESKTOP HERO / CONTENT STRUCTURE
       ======================================================== */

    .desktop-hero-grid,
    .desktop-content-grid {
        display: block;
    }


    .svg-arrow,
    .pagination-icon {
        display: inline-block;
        width: 20px;
        height: 20px;
        vertical-align: middle;
    }


    .pagination-icon {
        width: 18px;
        height: 18px;
    }


    /* ========================================================
       DESKTOP
       ======================================================== */

    @media (min-width: 768px) {

        header {
            height: 64px;
            padding: 0 34px;
        }


        .logo-img {
            height: 40px;
            width: 40px;
        }


        .brand-name {
            font-size: 17px;
        }


        .container {
            max-width: 1120px;
            margin: 30px auto 46px;
        }


        .system-ticker {
            margin-bottom: 22px;
        }


        .desktop-hero-grid {
            display: grid;
            grid-template-columns: minmax(300px, .86fr) minmax(0, 1.74fr);
            gap: 22px;
            align-items: stretch;
            margin-bottom: 22px;
        }


        .desktop-hero-grid .quote-slider-container,
        .desktop-hero-grid .slider-container {
            height: 100%;
            min-height: 300px;
            margin-bottom: 0;
        }


        .desktop-hero-grid .quote-slider-container {
            min-height: 300px;
        }


        .desktop-hero-grid .slider-container {
            height: 300px;
        }


        .quote-content-box {
            padding: 30px 32px;
        }


        .quote-content-box blockquote {
            font-size: 1.28rem;
            line-height: 1.55;
        }


        .desktop-content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(300px, .95fr);
            gap: 28px;
            align-items: start;
        }


        .desktop-content-grid > .section-heading {
            grid-column: 1;
        }


        .desktop-content-grid > .news-table,
        .desktop-content-grid > .pagination-bar {
            grid-column: 1;
        }


        .desktop-content-grid > .testimonials-section {
            grid-column: 2;
            grid-row: 1 / span 3;
            margin-top: 28px;
        }


        .section-heading,
        .testimonials-heading {
            font-size: 1.38rem;
        }


        .news-table td {
            padding: 16px 18px;
        }


        .td-img {
            width: 104px;
            height: 76px;
        }


        .td-title {
            font-size: 16px;
        }


        .testimonial-slider-container {
            height: 238px;
        }


        .testimonial-slide {
            padding: 28px;
        }


        .testimonial-text {
            font-size: 15px;
            line-height: 1.65;
        }


        .card {
            padding: 30px 34px;
            margin-top: 28px;
        }


        .app-download-card {
            margin-bottom: 30px;
        }


        .square-menu {
            top: 54px;
            width: 340px;
            border-radius: 14px;
        }


        .square-menu a {
            min-height: 50px;
            padding: 14px 17px;
            font-size: 14px;
        }

        .study-menu-toggle {
            min-height: 50px;
            padding: 14px 17px;
            font-size: 14px;
        }

        .study-submenu {
            margin-left: 38px;
        }

    }


    @media (min-width: 1180px) {

        .container {
            max-width: 1180px;
        }


        .desktop-hero-grid {
            grid-template-columns: minmax(340px, .82fr) minmax(0, 1.78fr);
            gap: 26px;
        }


        .desktop-hero-grid .quote-slider-container,
        .desktop-hero-grid .slider-container {
            min-height: 326px;
        }


        .desktop-hero-grid .slider-container {
            height: 326px;
        }


        .desktop-content-grid {
            grid-template-columns: minmax(0, 1.62fr) minmax(330px, .98fr);
            gap: 32px;
        }

    }


    @media (max-width: 480px) {

        .app-download-card {
            border-radius: 10px;
        }


        .system-ticker-label {
            padding: 0 10px;

            font-size: 10px;
        }


        .system-ticker-item {
            font-size: 13px;
        }


        .testimonial-slider-container {
            height: 165px;
        }


        .slider-container {
            height: 120px;
        }


        .container {
            margin: 16px auto;
        }


        .card {
            padding: 18px 16px;
        }


        .news-table td {
            padding: 12px;
        }


        .td-img {
            width: 72px;
            height: 54px;
        }


        .td-title {
            font-size: 14px;
        }
    }


    @media (max-width: 900px) {

        .footer-grid {
            grid-template-columns:
                1fr 1fr;

            gap: 30px;
        }
    }


    @media (max-width: 550px) {

        .footer-grid {
            grid-template-columns: 1fr;

            gap: 28px;
        }
    }


    /* Flexi MCP homepage promotion */
    .mcp-home-promo{position:relative;isolation:isolate;display:block;overflow:hidden;margin:22px 0 26px;padding:0;border:1px solid rgba(55,190,160,.35);border-radius:20px;background:radial-gradient(circle at 82% 10%,rgba(35,211,170,.2),transparent 30%),linear-gradient(120deg,#071b35 0%,#0b3151 55%,#104d50 100%);color:#fff;text-decoration:none;box-shadow:0 14px 36px rgba(0,28,55,.18);transition:transform .25s ease,box-shadow .25s ease}
    .mcp-home-promo:hover{transform:translateY(-3px);box-shadow:0 20px 42px rgba(0,28,55,.25)}
    .mcp-home-promo[hidden]{display:none}
    .mcp-promo-inner{position:relative;display:grid;grid-template-columns:minmax(0,1.25fr) minmax(210px,.75fr);align-items:center;gap:18px;padding:25px 28px}
    .mcp-promo-copy{position:relative;z-index:2;padding-right:12px}
    .mcp-promo-eyebrow{display:inline-flex;align-items:center;gap:7px;margin-bottom:10px;padding:6px 10px;border:1px solid rgba(120,245,211,.35);border-radius:999px;background:rgba(23,195,151,.13);color:#9ff6d9;font-size:11px;font-weight:800;letter-spacing:1.1px;text-transform:uppercase}
    .mcp-promo-copy h2{margin:0 0 9px;color:#fff;font-size:clamp(21px,3vw,31px);line-height:1.15}
    .mcp-promo-copy p{max-width:590px;margin:0;color:#d9eaf5;font-size:14px;line-height:1.65}
    .mcp-promo-cta{display:inline-flex;align-items:center;gap:8px;margin-top:17px;padding:10px 15px;border-radius:10px;background:#b8f34a;color:#102b36;font-size:13px;font-weight:800}
    .mcp-promo-art{position:relative;display:flex;min-height:155px;align-items:center;justify-content:center}
    .mcp-promo-orbit{position:absolute;width:190px;height:130px;border:1px dashed rgba(163,238,224,.38);border-radius:50%;transform:rotate(-20deg);animation:mcpOrbit 16s linear infinite}
    .mcp-promo-orbit:before,.mcp-promo-orbit:after{position:absolute;width:9px;height:9px;border-radius:50%;background:#a9f36a;content:"";box-shadow:0 0 14px #a9f36a}
    .mcp-promo-orbit:before{top:10px;left:22px}.mcp-promo-orbit:after{right:12px;bottom:12px;background:#75d9ff;box-shadow:0 0 14px #75d9ff}
    .mcp-ai-logos{position:relative;z-index:1;display:flex;align-items:center;justify-content:center;gap:10px}
    .mcp-ai-logo{display:flex;width:62px;height:62px;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,.2);border-radius:17px;background:rgba(255,255,255,.96);box-shadow:0 8px 22px rgba(0,0,0,.2)}
    .mcp-ai-logo img{display:block;width:39px;height:39px;object-fit:contain}
    .mcp-promo-art-label{position:absolute;right:0;bottom:0;left:0;color:#b8d9e6;font-size:10px;font-weight:700;letter-spacing:1.5px;text-align:center}
    .mcp-promo-close{position:absolute;z-index:5;top:10px;right:10px;display:grid;width:31px;height:31px;place-items:center;border:1px solid rgba(255,255,255,.28);border-radius:50%;background:rgba(4,17,31,.55);color:#fff;font-size:21px;line-height:1;cursor:pointer}
    .mcp-promo-close:hover{background:#fff;color:#09263a}
    @keyframes mcpOrbit{to{transform:rotate(340deg)}}
    @media(max-width:600px){.mcp-promo-inner{grid-template-columns:1fr;padding:22px 20px 19px}.mcp-promo-copy{padding-right:15px}.mcp-promo-art{min-height:105px}.mcp-promo-orbit{width:170px;height:100px}.mcp-ai-logo{width:53px;height:53px;border-radius:14px}.mcp-ai-logo img{width:34px;height:34px}.mcp-promo-art-label{bottom:-2px}}

    /* Show the MCP promotion as a centered, dismissible modal. */
    .mcp-home-promo{position:fixed;inset:0;z-index:99999;display:grid;place-items:center;margin:0;padding:22px;background:rgba(2,12,24,.76);backdrop-filter:blur(7px);-webkit-backdrop-filter:blur(7px);}
    .mcp-home-promo[hidden]{display:none}
    .mcp-promo-inner{width:min(760px,100%);border:1px solid rgba(130,235,210,.42);border-radius:22px;background:radial-gradient(circle at 82% 10%,rgba(35,211,170,.2),transparent 30%),linear-gradient(120deg,#071b35 0%,#0b3151 55%,#104d50 100%);box-shadow:0 28px 90px rgba(0,0,0,.48);}
    .mcp-promo-close{position:absolute;top:max(24px,calc(50% - 180px));right:max(24px,calc(50% - 380px));}
    @media(max-width:600px){.mcp-promo-close{top:max(18px,calc(50% - 245px));right:18px}.mcp-home-promo{padding:18px}.mcp-promo-inner{max-height:calc(100dvh - 44px);overflow:auto}}
    @media(prefers-reduced-motion:reduce){.mcp-home-promo,.mcp-promo-orbit{animation:none;transition:none}}

</style>

</head>


<body>


<header>

    <div class="header-left">

        <img
            src="https://i.postimg.cc/0Qm3PLw5/1771700279759-2.jpg"
            alt="Flexi Educational Consult Official Logo"
            class="logo-img">

        <span class="brand-name">
            Flexi Educational Consult
        </span>

    </div>


    <div class="menu-container">

        <button
            class="menu-btn"
            onclick="toggleMenu()"
            aria-label="Toggle Navigation Menu">

            <svg class="menu-svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path d="M4 6h16M4 12h16M4 18h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>

        </button>


        <div
            class="square-menu"
            id="squareMenu">

            <a href="/index.php">
                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 11.5L12 4l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-8.5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></span>
                <span class="menu-label">Home</span>
            </a>

            <a href="/videos.php">
                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M4 18.5A2.5 2.5 0 0 1 6.5 16H20" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M10 7l5 3-5 3V7z" fill="currentColor"/></svg></span>
                <span class="menu-label">Watch Video Lessons</span>
            </a>

            <button
                type="button"
                class="study-menu-toggle"
                id="study-menu-toggle"
                onclick="toggleStudyMenu(event)"
                aria-expanded="false"
                aria-controls="study-submenu">
                <span class="menu-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 0 4 22V5.5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="M4 5.5V19M8 7h8M8 11h8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="menu-label">Study</span>
                <svg class="study-chevron" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <div class="study-submenu" id="study-submenu">
                <a href="/study.php">
                    <span class="menu-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 0 4 22V5.5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="M4 5.5V19" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="menu-label">Past Questions</span>
                </a>
                <a href="/novel.php">
                    <span class="menu-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H19v18H7.5A2.5 2.5 0 0 0 5 22V4.5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="M5 4.5V19M9 7h6M9 11h7M9 15h5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="menu-label">Novels</span>
                </a>
                <a href="/scholarship.php">
                    <span class="menu-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 8.5 12 4l9 4.5-9 4.5-9-4.5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="M6 11.5V16c2.8 2.2 9.2 2.2 12 0v-4.5M21 9v5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="menu-label">Scholarships</span>
                </a>
            </div>

            <a href="/download-app.php">
                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3v11" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M7.5 10.5L12 15l4.5-4.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 20h14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                <span class="menu-label">Download Flexi</span>
            </a>

            <a href="/syllabus.php">
                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 4.5A2.5 2.5 0 0 1 6.5 2H20v18H6.5A2.5 2.5 0 0 0 4 22V4.5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M8 7h8M8 11h8M8 15h5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                <span class="menu-label">Access the JAMB and WAEC syllabus here</span>
            </a>

            <a href="/brochure.php">
                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 3h9l4 4v14H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 3v5h5M8 12h8M8 16h6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                <span class="menu-label">Access JAMB Brochure</span>
            </a>

            <a href="/cbt.php">
                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="13" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M8 21h8M12 17v4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                <span class="menu-label">CBT Simulator</span>
            </a>

            <a href="/groups.php">
                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17" cy="9" r="2.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0M15 14.5a4.5 4.5 0 0 1 5 5.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                <span class="menu-label">Classroom (Groups and chats)</span>
            </a>

            <a href="/purchase.php">
                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M3 10h18M7 15h4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                <span class="menu-label">Purchase Scratch Cards</span>
            </a>

            <a href="/pdf.php">
                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 3h9l4 4v14H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 3v5h5M8 14h8M8 17h6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                <span class="menu-label">Get your PDFs from here</span>
            </a>

            <a href="/location.php">
                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-12A7 7 0 0 0 5 9c0 5.8 7 12 7 12z" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="9" r="2.3" fill="none" stroke="currentColor" stroke-width="1.8"/></svg></span>
                <span class="menu-label">Tutorial Centers Near You</span>
            </a>

            <a href="/profile.php">
                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M5 20a7 7 0 0 1 14 0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                <span class="menu-label">User Profile</span>
            </a>

            <a
                href="#"
                id="auth-menu-btn">
                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M10 4h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M4 12h10M10 8l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <span class="menu-label">Login</span>
            </a>

        </div>

    </div>

</header>


<div class="container">


    <h1 class="sr-only">
        Flexi Educational Consult - Online JAMB WAEC CBT Exam Practice Portal
    </h1>


    <!-- ======================================================
         USER WELCOME
         ====================================================== -->

    <div id="welcome-banner">

        <span
            id="user-greeting"
            style="
                font-weight:bold;
                color:var(--blue);
                font-size:1.1rem;
            ">
        </span>

    </div>


    <!-- ======================================================
         SERVER-BUILT SYSTEM UPDATE
         The complete ticker HTML is constructed by PHP before
         the page is rendered. No JavaScript builds this content.
         ====================================================== -->

    <?php
    echo $serverSystemTickerHtml;
    ?>

    
    <!-- Flexi MCP promotion card: close to dismiss; card opens the full explainer. -->
    <section class="mcp-home-promo" id="mcp-home-promo" aria-label="Discover Flexi MCP">
        <button class="mcp-promo-close" id="mcp-promo-close" type="button" aria-label="Close this advertisement" title="Close advertisement">&times;</button>
        <a class="mcp-promo-inner" href="/mcp-advertisement.php" aria-label="Learn how to connect ChatGPT, Claude and Grok to Flexi Educational Consult">
            <div class="mcp-promo-copy">
                <span class="mcp-promo-eyebrow">Introducing Flexi MCP</span>
                <h2>Bring your AI assistant closer to your learning journey.</h2>
                <p>Connect supported AI assistants to Flexi Educational Consult and explore an easier way to access your learning context and tools—with your permission.</p>
                <span class="mcp-promo-cta">Explore the connection <span aria-hidden="true">→</span></span>
            </div>
            <div class="mcp-promo-art" aria-hidden="true">
                <span class="mcp-promo-orbit"></span>
                <div class="mcp-ai-logos">
                    <span class="mcp-ai-logo"><img src="https://chatgpt.com/unauth-mweb/images/chatgpt-icon-180x180.png" alt="ChatGPT" loading="eager" decoding="async" onerror="this.onerror=null;this.src=&quot;https://chatgpt.com/unauth-mweb/images/favicon-48x48.png&quot;"></span>
                    <span class="mcp-ai-logo"><img src="https://cdn.simpleicons.org/claude/D97757" alt="" loading="lazy"></span>
                    <span class="mcp-ai-logo"><img src="https://grok.com/images/favicon.svg" alt="" loading="lazy"></span>
                </div>
                <span class="mcp-promo-art-label">CHATGPT · CLAUDE · GROK</span>
            </div>
        </a>
    </section>



    <!-- ======================================================
         DESKTOP HERO LAYOUT
         Mobile remains a normal vertical flow. On desktop,
         the quote and main image slider form a dedicated hero
         area instead of simply becoming wider.
         ====================================================== -->
    <div class="desktop-hero-grid">

    <!-- ======================================================
         SERVER-RENDERED MOTIVATIONAL QUOTES
         ====================================================== -->

    <?php if (!empty($serverQuotes)): ?>

        <div
            id="quote-slider-container"
            class="quote-slider-container">

            <?php
            echo $serverQuoteHtml;
            ?>


            <div
                id="quote-dots"
                class="slider-dots">

                <?php
                echo $serverQuoteDotsHtml;
                ?>

            </div>

        </div>

    <?php endif; ?>


    <!-- ======================================================
         MAIN IMAGE SLIDER
         ====================================================== -->

    <div class="slider-container">
       <a href="/download-app.php" class="slider-slide active">
   <img
        src="https://i.postimg.cc/XvkqQc3F/20260418-185555-2.jpg"
        alt="JAMB UTME CBT Online Exam Practice Banner">
</a>

       <a href="/purchase.php" class="slider-slide">
   <img src="https://i.postimg.cc/pXBjLFpj/20260418-190953-2.jpg"
        alt="WAEC NECO SSCE Preparation Tutorials Banner"></a>

       <a href="/purchase.php" class="slider-slide">

    <img
        src="https://i.postimg.cc/76p3Srkc/Screenshot-20260418-191139-2.png"
        alt="Flexi Educational Consult Academic Registration Banner">

</a>

        <div class="slider-dots">
            <span class="dot active-dot"></span>
            <span class="dot"></span>
            <span class="dot"></span>
        </div>
    </div>

    </div>

    <!-- ======================================================
         FLEXI APP DOWNLOAD CARD
         Artwork ratio: 1536 x 445. The image is intentionally
         loaded through a single configurable image URL.
         ====================================================== -->
    <a
        class="app-download-card"
        href="<?php echo esc($appDownloadTargetUrl); ?>"
        aria-label="Download the Flexi Educational Consult CBT App">

        <img
            src="<?php echo esc($appDownloadImageUrl); ?>"
            alt="JAMB, WAEC and NECO CBT App for Mobile Devices - Download Now"
            width="1536"
            height="445"
            loading="lazy">

    </a>

    <!-- ======================================================
         DESKTOP CONTENT GRID
         News and testimonials share the desktop content area;
         mobile keeps the original vertical order.
         ====================================================== -->
    <div class="desktop-content-grid">

    <!-- ======================================================
         NEWS
         ====================================================== -->

    <h2 class="section-heading">
        News Updates
    </h2>

   <table class="news-table">
       <tbody id="news-table-body">
            <?php
            echo $serverNewsHtml;
            ?>
        </tbody>
    </table>


    <?php
    echo $paginationHtml;
    ?>


    <!-- ======================================================
         TESTIMONIALS
         ====================================================== -->

    <div class="testimonials-section">

        <h2 class="testimonials-heading">
            What Our Students Say
        </h2>


        <div class="testimonial-slider-container">


            <div class="testimonial-slide active">

                <div class="student-info">

                    <div class="student-avatar">
                        CO
                    </div>

                    <div class="student-details">

                        <h4>
                            Chidi O.
                        </h4>

                        <span>
                            JAMB Candidate (Score: 312)
                        </span>

                    </div>

                </div>


                <p class="testimonial-text">

                    "The CBT Simulator on Flexi Tutors is
                    the closest thing to the actual JAMB exam.
                    It gave me the speed and accuracy I needed
                    to score over 300!"

                </p>

            </div>


            <div class="testimonial-slide">

                <div class="student-info">

                    <div class="student-avatar">
                        AA
                    </div>

                    <div class="student-details">

                        <h4>
                            Amina A.
                        </h4>

                        <span>
                            WAEC Student (5 A1s)
                        </span>

                    </div>

                </div>


                <p class="testimonial-text">

                    "I downloaded all my past questions
                    in PDF here. The online classroom groups
                    kept me accountable during my final
                    revisions. Thank you, Flexi!"

                </p>

            </div>


            <div class="testimonial-slide">

                <div class="student-info">

                    <div class="student-avatar">
                        TE
                    </div>

                    <div class="student-details">

                        <h4>
                            Tunde E.
                        </h4>

                        <span>
                            Post-UTME Student
                        </span>

                    </div>

                </div>


                <p class="testimonial-text">

                    "Highly recommended! The instant admission
                    updates kept me from missing important
                    post-UTME screening dates. Exceptional
                    platform."

                </p>

            </div>


        </div>

    </div>

    </div>


    <!-- ======================================================
         CUSTOMER CARE
         ====================================================== -->

    <div class="card">

        <h3>
            Customer Care
        </h3>


        <form id="contact-form">

            <input
                type="email"
                name="email"
                id="contact-email"
                placeholder="Your Email Address"
                required>


            <textarea
                name="message"
                rows="3"
                placeholder="How can we help you?"
                required></textarea>


            <button
                type="submit"
                id="submit-btn"
                class="btn-green">

                Submit Inquiry

            </button>

        </form>

    </div>


</div>


<!-- ========================================================
     FOOTER
     ======================================================== -->

<footer class="footer">

    <div class="footer-grid">


        <div class="footer-col">

            <p class="footer-about">

                We empower Nigerian students with admission
                updates, CBT preparation, tutorials,
                past questions in PDF, and premium
                educational support.

            </p>

        </div>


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
                        rel="noopener">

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
                        Classroom Groups and chats
                    </a>
                </li>

                <li>
    <a href="/terms.php">
        Terms and Conditions
    </a>
</li>

<li>
    <a href="/policy.php">
        Privacy Policy
    </a>
</li>

                <li>
                    <a href="/location.php">
                        Tutorial Centres
                    </a>
                </li>

            </ul>

        </div>


        <div class="footer-col">

            <h4>
                Support & Community
            </h4>


            <div class="contact-group">

                <a
                    href="https://whatsapp.com/channel/0029Vb6Lhoc3rZZW8SRooE3u"
                    target="_blank"
                    class="whatsapp-channel-link">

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

        </div>


        <div class="footer-col social-links">

            <h4>
                Follow Us
            </h4>


            <ul class="footer-links-list">

                <li>
                    <a
                        href="https://www.facebook.com/profile.php?id=61589793118693"
                        target="_blank">

                        Facebook @flexieduconsult

                    </a>
                </li>


                <li>
                    <a
                        href="https://instagram.com/flexieduconsult2000"
                        target="_blank">

                        Instagram @flexieduconsult2000

                    </a>
                </li>


                <li>
                    <a
                        href="https://www.tiktok.com/@flexieduconsult"
                        target="_blank">

                        TikTok @flexieduconsult

                    </a>
                </li>

            </ul>

        </div>


    </div>


    <div class="footer-bottom">

        &copy;
        <?php
        echo $currentYear;
        ?>
        Flexi Educational Consult.
        All Rights Reserved.

    </div>

</footer>


<!-- ========================================================
     SUPPORT WIDGET
     ======================================================== -->

<div
    id="support-widget"
    style="
        position:fixed;
        bottom:20px;
        right:20px;
        z-index:9999;
        display:flex;
        flex-direction:column;
        align-items:flex-end;
        gap:10px;
    ">


    <div
        id="support-tooltip"
        style="
            background:#003366;
            color:white;
            padding:10px 15px;
            border-radius:20px 20px 0px 20px;
            font-size:0.85rem;
            box-shadow:0 4px 10px rgba(0,0,0,0.2);
            animation:fadeIn 0.5s;
            opacity:1;
        ">

        Chat with Jarvis AI for support

    </div>


    <button
        id="support-btn"
        onclick="window.location.href='/contactsupport.php'"
        aria-label="Support Chat"
        style="
            background:#2E8B57;
            border:none;
            width:60px;
            height:60px;
            border-radius:50%;
            cursor:pointer;
            box-shadow:0 4px 15px rgba(0,0,0,0.3);
            display:flex;
            align-items:center;
            justify-content:center;
            transition:transform 0.3s;
        ">

        <svg
            width="30"
            height="30"
            viewBox="0 0 24 24"
            fill="white">

            <path
                d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/>

        </svg>

    </button>

</div>


<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>


<script type="module">

// ============================================================
// FIREBASE AUTH ONLY
//
// Announcement and quotes have been moved to PHP.
// They are NO LONGER fetched from Firestore here.
// ============================================================

import {
    initializeApp
} from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";

import {
    getAuth,
    onAuthStateChanged,
    signOut
} from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";


// ============================================================
// DISABLE COPY / CUT / PASTE
// ============================================================

document.addEventListener(
    'copy',
    (e) => e.preventDefault()
);

document.addEventListener(
    'cut',
    (e) => e.preventDefault()
);

document.addEventListener(
    'paste',
    (e) => e.preventDefault()
);


// ============================================================
// FIREBASE CONFIG
// ============================================================

const firebaseConfig = {

    apiKey:
        "AIzaSyA0bM6pk1T1peGSS7quvFPEMOMuplnNRNM",

    authDomain:
        "auth.flexieduconsult.com.ng",

    projectId:
        "waec2026jamb2027"
};


const app =
    initializeApp(firebaseConfig);

const auth =
    getAuth(app);


// ============================================================
// USER AUTHENTICATION
// ============================================================

onAuthStateChanged(
    auth,
    (user) => {

        const welcomeBanner =
            document.getElementById(
                'welcome-banner'
            );

        const userGreeting =
            document.getElementById(
                'user-greeting'
            );

        const authMenuBtn =
            document.getElementById(
                'auth-menu-btn'
            );

        const contactEmail =
            document.getElementById(
                'contact-email'
            );


        if (user) {

            welcomeBanner.style.display =
                "block";


            const name =
                user.displayName ||
                user.email.split('@')[0];


            userGreeting.innerHTML =
                `Welcome back,
                <span style="color:var(--green)">
                    ${name}
                </span>`;


            authMenuBtn.querySelector('.menu-label').innerText =
                "Logout";


            authMenuBtn.style.color =
                "#ff4d4d";


            authMenuBtn.onclick =
                async (e) => {

                    e.preventDefault();

                    await signOut(auth);

                    window.location.reload();

                };


            if (contactEmail) {

                contactEmail.value =
                    user.email;

            }


        } else {

            welcomeBanner.style.display =
                "none";


            authMenuBtn.querySelector('.menu-label').innerText =
                "Login";


            authMenuBtn.style.color =
                "white";


            authMenuBtn.onclick =
                () => {

                    window.location.href =
                        "/login.php";

                };

        }

    }
);


// ============================================================
// CONTACT FORM
// ============================================================

const contactForm =
    document.getElementById(
        'contact-form'
    );


const submitBtn =
    document.getElementById(
        'submit-btn'
    );


contactForm.addEventListener(
    'submit',
    async (e) => {

        e.preventDefault();


        submitBtn.disabled =
            true;


        submitBtn.innerText =
            "Sending...";


        const formData =
            new FormData(
                contactForm
            );


        try {

            const response =
                await fetch(
                    "https://formspree.io/f/xojywaeg",
                    {
                        method: "POST",

                        body: formData,

                        headers: {
                            "Accept":
                                "application/json"
                        }
                    }
                );


            if (response.ok) {

                Toastify({

                    text:
                        "Inquiry sent successfully!",

                    duration: 4000,

                    gravity: "top",

                    position: "right",

                    style: {
                        background:
                            "#2E8B57"
                    }

                }).showToast();


                contactForm.reset();


            } else {

                throw new Error();

            }


        } catch (error) {

            Toastify({

                text:
                    "Failed to send. Try again.",

                duration: 4000,

                gravity: "top",

                position: "right",

                style: {
                    background:
                        "#b22222"
                }

            }).showToast();


        } finally {

            submitBtn.disabled =
                false;

            submitBtn.innerText =
                "Submit Inquiry";

        }

    }
);


// ============================================================
// MOBILE / DESKTOP MENU
// ============================================================

window.toggleMenu =
    () => {

        const m =
            document.getElementById(
                'squareMenu'
            );


        m.classList.toggle('menu-open');

    };


// ============================================================
// STUDY SUBMENU
// ============================================================
window.toggleStudyMenu =
    (event) => {

        if (event) {
            event.stopPropagation();
        }

        const submenu =
            document.getElementById(
                'study-submenu'
            );

        const button =
            document.getElementById(
                'study-menu-toggle'
            );

        if (!submenu || !button) {
            return;
        }

        const isOpen =
            submenu.classList.contains('open');

        submenu.classList.toggle(
            'open',
            !isOpen
        );

        button.setAttribute(
            'aria-expanded',
            String(!isOpen)
        );
    };


document.addEventListener(
    'click',
    (e) => {

        const m =
            document.getElementById(
                'squareMenu'
            );

        const b =
            document.querySelector(
                '.menu-btn'
            );


        if (
            m &&
            m.classList.contains('menu-open') &&
            !m.contains(e.target) &&
            !b.contains(e.target)
        ) {

            m.classList.remove('menu-open');

            const submenu =
                document.getElementById(
                    'study-submenu'
                );

            const studyButton =
                document.getElementById(
                    'study-menu-toggle'
                );

            if (submenu) {
                submenu.classList.remove('open');
            }

            if (studyBut
    
    // Dismiss the MCP homepage advertisement for this browser.
    (function () {
        const promo = document.getElementById('mcp-home-promo');
        const closeButton = document.getElementById('mcp-promo-close');
        if (!promo || !closeButton) return;
        try {
            if (window.localStorage.getItem('flexi_mcp_promo_dismissed_v2') === '1') {
                promo.hidden = true;
                return;
            }
        } catch (error) {}
        closeButton.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            promo.hidden = true;
            try { window.localStorage.setItem('flexi_mcp_promo_dismissed_v2', '1'); } catch (error) {}
        });
    })();

ton) {
                studyButton.setAttribute(
                    'aria-expanded',
                    'false'
                );
            }

        }

    }
);


// ============================================================
// MAIN IMAGE SLIDER
// ============================================================

const slides =
    document.querySelectorAll(
        '.slider-slide'
    );


const dots =
    document.querySelectorAll(
        '.slider-container > .slider-dots .dot'
    );


let currentSlide = 0;


function showSlide(index) {

    slides.forEach(
        (slide) => {

            slide.classList.remove(
                'active'
            );

        }
    );


    dots.forEach(
        (dot) => {

            dot.classList.remove(
                'active-dot'
            );

        }
    );


    if (slides[index]) {

        slides[index]
            .classList.add(
                'active'
            );

    }


    if (dots[index]) {

        dots[index]
            .classList.add(
                'active-dot'
            );

    }

}


setInterval(
    () => {

        currentSlide++;


        if (
            currentSlide >=
            slides.length
        ) {

            currentSlide = 0;

        }


        showSlide(
            currentSlide
        );

    },
    5000
);


// ============================================================
// SERVER-RENDERED QUOTE SLIDER
//
// PHP already placed all quote HTML in the page.
// JavaScript only changes which server-rendered quote
// is visible.
// ============================================================

const quoteSlides =
    document.querySelectorAll(
        '.quote-slider-container .quote-slide'
    );


const quoteDots =
    document.querySelectorAll(
        '#quote-dots .dot'
    );


let currentQuoteIndex = 0;


if (
    quoteSlides.length > 1
) {

    setInterval(
        () => {

            quoteSlides[
                currentQuoteIndex
            ].classList.remove(
                'active'
            );


            if (
                quoteDots[
                    currentQuoteIndex
                ]
            ) {

                quoteDots[
                    currentQuoteIndex
                ].classList.remove(
                    'active-dot'
                );

            }


            currentQuoteIndex =
                (
                    currentQuoteIndex + 1
                ) %
                quoteSlides.length;


            quoteSlides[
                currentQuoteIndex
            ].classList.add(
                'active'
            );


            if (
                quoteDots[
                    currentQuoteIndex
                ]
            ) {

                quoteDots[
                    currentQuoteIndex
                ].classList.add(
                    'active-dot'
                );

            }

        },
        5000
    );

}


// ============================================================
// TESTIMONIAL SLIDER
// ============================================================

const tSlides =
    document.querySelectorAll(
        '.testimonial-slide'
    );


let currentTSlide = 0;


function showNextTestimonial() {

    if (tSlides.length < 2) {
        return;
    }


    const oldSlide =
        tSlides[
            currentTSlide
        ];


    oldSlide.classList.remove(
        'active'
    );


    oldSlide.classList.add(
        'exit'
    );


    currentTSlide =
        (
            currentTSlide + 1
        ) %
        tSlides.length;


    const nextSlide =
        tSlides[
            currentTSlide
        ];


    nextSlide.classList.remove(
        'exit'
    );


    nextSlide.classList.add(
        'active'
    );


    setTimeout(
        () => {

            if (
                !oldSlide.classList.contains(
                    'active'
                )
            ) {

                oldSlide.classList.remove(
                    'exit'
                );

            }

        },
        600
    );

}


setInterval(
    showNextTestimonial,
    6000
);


// ============================================================
// SUPPORT TOOLTIP
// ============================================================

window.addEventListener(
    'load',
    () => {

        setTimeout(
            () => {

                const tooltip =
                    document.getElementById(
                        'support-tooltip'
                    );


                if (tooltip) {

                    tooltip.style.transition =
                        'opacity 0.5s ease';


                    tooltip.style.opacity =
                        '0';


                    setTimeout(
                        () => {

                            tooltip.style.display =
                                'none';

                        },
                        500
                    );

                }

            },
            5000
        );

    }
);

</script>
    <script src="/assets/js/disable-copy-paste.js" defer></script>

<link rel="stylesheet" href="/assets/css/christmas-theme.css">
<script src="/assets/js/christmas-theme.js" defer></script>
</body>
</html>
