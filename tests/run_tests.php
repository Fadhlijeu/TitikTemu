<?php
/**
 * TitikTemu Automated Test Runner
 * Executes unit, integration, and security test scenarios as required by project.md
 * Uses in-memory SQLite PDO compatibility mode to execute without requiring MySQL service running.
 */

declare(strict_types=1);

// Set testing environment
putenv('APP_ENV=testing');

require_once dirname(__DIR__) . '/public/bootstrap.php';

use App\Core\Auth;
use App\Core\CSRF;
use App\Core\Database;
use App\Core\Session;
use App\Core\UploadStorage;
use App\Core\Validator;
use App\Core\View;
use App\Models\CampusMap;
use App\Models\Category;
use App\Models\Claim;
use App\Models\ClaimEvidence;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Report;
use App\Models\ReportImage;
use App\Models\SearchSynonym;
use App\Models\StatusHistory;
use App\Models\User;
use App\Services\CampusMapSeeder;
use App\Services\ItemMatcher;

class TestSuite
{
    private PDO $pdo;
    private int $passed = 0;
    private int $failed = 0;
    private array $results = [];

    public function __construct()
    {
        // Setup SQLite in-memory test database
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        // Register MySQL NOW() compatibility function in SQLite
        if (PHP_VERSION_ID >= 80400 && class_exists(\Pdo\Sqlite::class)) {
            $sqlitePdo = PDO::connect('sqlite::memory:', null, null, $options);
            $sqlitePdo->createFunction('NOW', function () {
                return date('Y-m-d H:i:s');
            });
            $this->pdo = $sqlitePdo;
        } else {
            $this->pdo = new PDO('sqlite::memory:', null, null, $options);
            $this->pdo->sqliteCreateFunction('NOW', function () {
                return date('Y-m-d H:i:s');
            });
        }

        Database::setConnection($this->pdo);
        $this->migrateTestSchema();
    }

    private function migrateTestSchema(): void
    {
        $this->pdo->exec("
            CREATE TABLE users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                full_name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                password_hash TEXT NOT NULL,
                role TEXT NOT NULL DEFAULT 'student',
                phone TEXT,
                is_active INTEGER NOT NULL DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE categories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL UNIQUE,
                slug TEXT NOT NULL UNIQUE,
                description TEXT,
                icon TEXT DEFAULT 'package',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE locations (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL UNIQUE,
                building TEXT NOT NULL,
                description TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE reports (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                category_id INTEGER NOT NULL,
                location_id INTEGER NOT NULL,
                report_type TEXT NOT NULL,
                title TEXT NOT NULL,
                description TEXT NOT NULL,
                brand TEXT,
                color TEXT,
                private_details TEXT,
                event_date DATE NOT NULL,
                event_time TIME,
                status TEXT NOT NULL DEFAULT 'published',
                reference_code TEXT NOT NULL UNIQUE,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE report_images (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                report_id INTEGER NOT NULL,
                image_path TEXT NOT NULL,
                original_name TEXT NOT NULL,
                mime_type TEXT NOT NULL,
                size_bytes INTEGER NOT NULL,
                sort_order INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE claims (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                report_id INTEGER NOT NULL,
                claimant_id INTEGER NOT NULL,
                related_lost_report_id INTEGER,
                claim_message TEXT NOT NULL,
                status TEXT NOT NULL DEFAULT 'pending',
                reviewed_by INTEGER,
                review_note TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                reviewed_at DATETIME
            );

            CREATE TABLE claim_evidences (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                claim_id INTEGER NOT NULL,
                file_path TEXT NOT NULL,
                original_name TEXT NOT NULL,
                mime_type TEXT NOT NULL,
                size_bytes INTEGER NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE status_histories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                report_id INTEGER NOT NULL,
                actor_id INTEGER NOT NULL,
                old_status TEXT NOT NULL,
                new_status TEXT NOT NULL,
                note TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE search_synonyms (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                canonical_term TEXT NOT NULL,
                alias_term TEXT NOT NULL
            );

            CREATE TABLE notifications (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                type TEXT NOT NULL,
                title TEXT NOT NULL,
                message TEXT NOT NULL,
                link_url TEXT,
                related_report_id INTEGER,
                related_claim_id INTEGER,
                is_read INTEGER NOT NULL DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE campus_buildings (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                code TEXT NOT NULL UNIQUE,
                name TEXT NOT NULL,
                campus_name TEXT NOT NULL,
                address TEXT NOT NULL,
                floors_count INTEGER NOT NULL,
                pos_x REAL NOT NULL DEFAULT 0,
                pos_z REAL NOT NULL DEFAULT 0,
                width_m REAL NOT NULL DEFAULT 28,
                depth_m REAL NOT NULL DEFAULT 34,
                floor_height_m REAL NOT NULL DEFAULT 3.7,
                verification_status TEXT NOT NULL DEFAULT 'verified_exterior',
                summary TEXT,
                source_notes TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE campus_floors (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                building_id INTEGER NOT NULL,
                floor_number INTEGER NOT NULL,
                label TEXT NOT NULL,
                source_status TEXT NOT NULL DEFAULT 'unverified_placeholder',
                is_typical_layout INTEGER NOT NULL DEFAULT 0,
                source_note TEXT NOT NULL,
                viewbox_w INTEGER NOT NULL DEFAULT 1000,
                viewbox_h INTEGER NOT NULL DEFAULT 1200,
                geometry_json TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE(building_id, floor_number)
            );

            CREATE TABLE campus_rooms (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                building_id INTEGER NOT NULL,
                floor_id INTEGER NOT NULL,
                room_code TEXT NOT NULL,
                room_name TEXT NOT NULL,
                category TEXT NOT NULL,
                status TEXT NOT NULL DEFAULT 'unknown',
                description TEXT,
                geometry_json TEXT NOT NULL,
                metadata_json TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE(building_id, floor_id, room_code)
            );
        ");
    }

    public function assert(string $testId, string $scenario, bool $condition, string $expected, string $actual): void
    {
        if ($condition) {
            $this->passed++;
            $status = 'PASS';
        } else {
            $this->failed++;
            $status = 'FAIL';
        }

        $this->results[] = [
            'id'       => $testId,
            'scenario' => $scenario,
            'expected' => $expected,
            'actual'   => $actual,
            'status'   => $status,
        ];

        $badge = $condition ? "\033[32m[PASS]\033[0m" : "\033[31m[FAIL]\033[0m";
        echo "{$badge} {$testId}: {$scenario}\n";
    }

    public function runAll(): void
    {
        echo "============================================================\n";
        echo " TitikTemu Black-Box & Integration Test Execution\n";
        echo "============================================================\n\n";

        // TC-01: User Registration
        $userId = User::create([
            'full_name' => 'Fadhlur Test',
            'email'     => 'test@titiktemu.test',
            'password'  => 'secret123',
            'role'      => 'student',
        ]);
        $this->assert('TC-01', 'User Registration with password hashing', $userId > 0, 'New user ID > 0', "User created ID: {$userId}");

        // TC-02: Valid Login
        $loginOk = Auth::attempt('test@titiktemu.test', 'secret123');
        $this->assert('TC-02', 'Login with valid credentials', $loginOk === true && Auth::check(), 'Login success & session created', 'Auth state: ' . (Auth::check() ? 'authenticated' : 'unauthenticated'));

        // TC-03: Invalid Login
        $invalidLogin = Auth::attempt('test@titiktemu.test', 'wrongpassword');
        $this->assert('TC-03', 'Login rejected with incorrect password', $invalidLogin === false, 'Login rejected', 'Rejected: ' . (!$invalidLogin ? 'true' : 'false'));

        // TC-04: Logout
        Auth::logout();
        $this->assert('TC-04', 'Logout clears session', !Auth::check(), 'Session destroyed', 'Auth check: ' . (Auth::check() ? 'logged in' : 'logged out'));

        // Re-login as student
        Auth::attempt('test@titiktemu.test', 'secret123');

        // Create Admin User
        $adminId = User::create([
            'full_name' => 'Admin Test',
            'email'     => 'admin_test@titiktemu.test',
            'password'  => 'admin123',
            'role'      => 'admin',
        ]);

        // Setup Category & Location
        $catId = Category::create(['name' => 'Elektronik Test', 'slug' => 'elektronik-test']);
        $locId = Location::create(['name' => 'Perpustakaan Test', 'building' => 'Gedung A']);

        // TC-05: Create Lost Report
        $lostId = Report::create([
            'user_id'     => $userId,
            'category_id' => $catId,
            'location_id' => $locId,
            'report_type' => 'lost',
            'title'       => 'Dompet Kulit Cokelat Eiger',
            'description' => 'Dompet pria lipat dua berisi kartu identitas mahasiswa',
            'brand'       => 'Eiger',
            'color'       => 'Cokelat',
            'event_date'  => '2026-11-20',
        ]);
        $this->assert('TC-05', 'Create Lost Report', $lostId > 0, 'Report created', "Lost Report ID: {$lostId}");

        // TC-06: Create Found Report
        $foundId = Report::create([
            'user_id'         => $userId,
            'category_id'     => $catId,
            'location_id'     => $locId,
            'report_type'     => 'found',
            'title'           => 'Laptop ASUS VivoBook 14 Silver',
            'description'     => 'Laptop ditemukan di meja baris 3 Lab Komputer',
            'brand'           => 'ASUS',
            'color'           => 'Silver',
            'private_details' => 'Ada stiker astronot di cover depan',
            'event_date'      => '2026-11-20',
        ]);
        $this->assert('TC-06', 'Create Found Report with Private Details', $foundId > 0, 'Report created', "Found Report ID: {$foundId}");

        // TC-07: Read Reports & Public Guard
        $pubRep = Report::findById($foundId, false);
        $this->assert('TC-07', 'Read Report publicly hides private characteristics', !isset($pubRep['private_details']), 'private_details stripped', 'private_details exists: ' . (isset($pubRep['private_details']) ? 'yes' : 'no'));

        // TC-08: Search Synonym Expansion
        $this->pdo->exec("INSERT INTO search_synonyms (canonical_term, alias_term) VALUES ('dompet', 'wallet'), ('laptop', 'notebook')");
        $expanded = SearchSynonym::expandTerms('dompet');
        $this->assert('TC-08', 'Synonym dictionary expands search terms', in_array('wallet', $expanded, true), 'wallet included in expanded terms', implode(', ', $expanded));

        // TC-09: Filter Reports by Type
        $filterRes = Report::search(['type' => 'lost']);
        $this->assert('TC-09', 'Filter reports by type=lost', count($filterRes['items']) >= 1 && $filterRes['items'][0]['report_type'] === 'lost', 'Only lost reports returned', 'Found ' . count($filterRes['items']) . ' lost reports');

        // TC-10: Edit Owned Report
        $updateOk = Report::update($lostId, [
            'category_id'     => $catId,
            'location_id'     => $locId,
            'title'           => 'Dompet Kulit Cokelat Eiger (Revisi)',
            'description'     => 'Dompet pria lipat dua revisi deskripsi',
            'brand'           => 'Eiger',
            'color'           => 'Cokelat Gelap',
            'private_details' => null,
            'event_date'      => '2026-11-20',
            'event_time'      => null,
        ]);
        $updatedRep = Report::findById($lostId, true);
        $this->assert('TC-10', 'Edit owned report persists changes', $updateOk && $updatedRep['title'] === 'Dompet Kulit Cokelat Eiger (Revisi)', 'Title updated', $updatedRep['title']);

        // TC-11: Submit Claim by Another User
        $claimantId = User::create([
            'full_name' => 'Budi Claimant',
            'email'     => 'budi_claimant@titiktemu.test',
            'password'  => 'claimant123',
            'role'      => 'student',
        ]);
        $claimantLostId = Report::create([
            'user_id'     => $claimantId,
            'category_id' => $catId,
            'location_id' => $locId,
            'report_type' => 'lost',
            'title'       => 'Laptop ASUS VivoBook 14 Hilang',
            'description' => 'Laptop tertinggal di ruang kuliah setelah kelas selesai.',
            'brand'       => 'ASUS',
            'color'       => 'Silver',
            'event_date'  => '2026-11-20',
        ]);
        $claimId = Claim::create([
            'report_id'              => $foundId,
            'claimant_id'            => $claimantId,
            'related_lost_report_id' => $claimantLostId,
            'claim_message'          => 'Laptop ini milik saya yang tertinggal saat kuliah selesai.',
        ]);
        $this->assert('TC-11', 'Submit ownership claim on found item', $claimId > 0, 'Claim created with pending status', "Claim ID: {$claimId}");

        // TC-12: Duplicate Claim Prevention
        $isDuplicate = Claim::hasPendingClaim($foundId, $claimantId);
        $this->assert('TC-12', 'Detect pending duplicate claim for same user', $isDuplicate === true, 'Duplicate detected', 'isDuplicate: true');

        // TC-13: Claim Approval & Atomic Transaction
        $approveOk = Claim::approve($claimId, $adminId, 'Bukti fisik serial number cocok');
        $approvedClaim = Claim::findById($claimId);
        $foundRepAfter = Report::findById($foundId, true);
        $lostRepAfter = Report::findById($claimantLostId, true);
        $this->assert('TC-13', 'Approve claim marks found item returned & related lost report resolved', 
            $approveOk && $approvedClaim['status'] === 'approved' && $foundRepAfter['status'] === 'returned' && $lostRepAfter['status'] === 'resolved',
            'Status transitioned to returned and resolved',
            "Found status: {$foundRepAfter['status']}, Lost status: {$lostRepAfter['status']}"
        );

        // TC-14: Audit Trail / Status History Logging
        $history = StatusHistory::getByReportId($foundId);
        $this->assert('TC-14', 'Status history audit trail records changes', count($history) >= 1, 'History logs exist', count($history) . ' audit logs recorded');

        // TC-15: CSRF Token Generation & Validation
        $token = CSRF::token();
        $validToken = CSRF::validate($token);
        $invalidToken = CSRF::validate('invalid_token_123');
        $this->assert('TC-15', 'CSRF token creation and strict comparison', $validToken && !$invalidToken, 'Valid matches, invalid fails', 'Token valid: true, Invalid caught: true');

        // TC-16: Form Validation Fails on Missing Required Fields
        $v = Validator::make(['email' => 'invalid-email'], [
            'email'    => 'required|email',
            'password' => 'required',
        ]);
        $this->assert('TC-16', 'Validator catches invalid email and missing password', $v->fails() && count($v->errors()) === 2, '2 errors detected', count($v->errors()) . ' errors');

        // TC-17: Delete Category Guard when in use
        $delCatOk = Category::delete($catId);
        $this->assert('TC-17', 'Category delete restricted when reports are attached', $delCatOk === false, 'Delete prevented', 'Delete returned: false');

        // ------------------------------------------------------------
        // Slice 2: Core & Helpers Hardening (TC-18 .. TC-21)
        // ------------------------------------------------------------

        // TC-18: Auth enforces is_active === 1 and invalidates deactivated user session while preserving flashes
        $deactUserId = User::create([
            'full_name' => 'Deactivated User',
            'email'     => 'deact@titiktemu.test',
            'password'  => 'pass1234',
            'role'      => 'student',
        ]);
        Auth::attempt('deact@titiktemu.test', 'pass1234');
        Session::flash('notice_keep', 'tetap-ada');
        User::update($deactUserId, ['is_active' => 0]);
        Auth::clearCache();
        $deactCheck = Auth::check();
        $deactUser = Auth::user();
        $deactId = Auth::id();
        $deactRole = Auth::role();
        $flashSurvived = Session::flash('notice_keep') === 'tetap-ada';
        $this->assert(
            'TC-18',
            'Auth invalidates deactivated user session while preserving flashes',
            $deactCheck === false && $deactUser === null && $deactId === null && $deactRole === 'guest' && $flashSurvived,
            'Session invalidated, role=guest, flash preserved',
            'check=' . ($deactCheck ? 'true' : 'false') . ', role=' . $deactRole . ', flash=' . ($flashSurvived ? 'ok' : 'lost')
        );

        // TC-19: View::render() uses EXTR_SKIP and isolates sections/buffers
        $viewHtml = View::render('auth.login', [
            'pageTitle' => 'Login Test',
            'viewPath'  => '/tmp/hijack.php',
            'layout'    => 'nonexistent',
        ], 'layouts.auth');
        $missingViewThrew = false;
        $obBefore = ob_get_level();
        try {
            View::render('public.does-not-exist-xyz', [], null);
        } catch (\RuntimeException $e) {
            $missingViewThrew = true;
        }
        $obAfter = ob_get_level();
        $this->assert(
            'TC-19',
            'View::render uses EXTR_SKIP and preserves buffer levels on errors',
            str_contains($viewHtml, 'Login Test') && $missingViewThrew && $obBefore === $obAfter,
            'Rendered safely with EXTR_SKIP, exception thrown cleanly',
            'len=' . strlen($viewHtml) . ', threw=' . ($missingViewThrew ? 'yes' : 'no') . ', obMatch=' . ($obBefore === $obAfter ? 'yes' : 'no')
        );

        // TC-20: helpers old(), asset(), and status_badge()
        Session::flash('old', ['title' => 'Dompet Biru', 'brand' => 'Eiger']);
        $old1 = old('title');
        $old2 = old('title');
        $oldBrand = old('brand');
        Session::flash('old', ['title' => 'Kunci Motor']);
        $oldRefreshed = old('title');
        $assetUpload = asset('uploads/reports/sample.jpg');
        $assetAsset = asset('assets/images/placeholder.svg');
        $badgeReturned = status_badge('returned');
        $badgePending = status_badge('pending');
        $this->assert(
            'TC-20',
            'Helpers old() caches flash across calls, asset() keeps uploads/, status_badge() uses status-chip',
            $old1 === 'Dompet Biru' && $old2 === 'Dompet Biru' && $oldBrand === 'Eiger'
                && $oldRefreshed === 'Kunci Motor'
                && str_ends_with($assetUpload, '/uploads/reports/sample.jpg') && !str_contains($assetUpload, '/assets/uploads/')
                && str_ends_with($assetAsset, '/assets/images/placeholder.svg')
                && str_contains($badgeReturned, 'status-chip chip-returned')
                && str_contains($badgePending, 'status-chip chip-pending'),
            'old() repeatable, uploads/ intact, status-chip classes emitted',
            "old1={$old1}, old2={$old2}, refreshed={$oldRefreshed}, upload={$assetUpload}"
        );

        // TC-21: Validator strict rules (0/'0', mb_strlen, positive_int, date_format, time_format, exists)
        $vPass = Validator::make([
            'zero_str'    => '0',
            'title'       => 'Éclair', // 6 chars in UTF-8, 7 bytes
            'category_id' => $catId,
            'event_date'  => '2026-11-26',
            'event_time'  => '14:30',
        ], [
            'zero_str'    => 'required|in:0,1',
            'title'       => 'required|min:6|max:6',
            'category_id' => 'required|positive_int|exists:categories,id',
            'event_date'  => 'required|date_format:Y-m-d',
            'event_time'  => 'time_format:H:i,H:i:s',
        ]);
        $vFail = Validator::make([
            'category_id' => '0',
            'location_id' => '999999',
            'event_date'  => '2026-02-31',
            'event_time'  => '25:99',
            'title'       => 'Abc',
        ], [
            'category_id' => 'required|positive_int',
            'location_id' => 'required|positive_int|exists:locations,id',
            'event_date'  => 'required|date_format:Y-m-d',
            'event_time'  => 'time_format:H:i,H:i:s',
            'title'       => 'required|min:4',
        ]);
        $this->assert(
            'TC-21',
            'Validator enforces positive_int, strict date/time formats, UTF-8 mb_strlen, zero values, and exists',
            $vPass->passes() && $vFail->fails() && count($vFail->errors()) === 5 && Validator::exists('categories', 'id', $catId) && !Validator::exists('categories', 'id', 999999),
            'vPass passes; vFail reports 5 errors',
            'vPass=' . ($vPass->passes() ? 'pass' : json_encode($vPass->errors())) . ', vFailCount=' . count($vFail->errors())
        );

        // ------------------------------------------------------------
        // Slice 3: UploadStorage Security & ReportImage (TC-22 .. TC-24)
        // ------------------------------------------------------------
        $scratchBase = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'upload_test_' . bin2hex(random_bytes(4));
        $tmpPublic = $scratchBase . DIRECTORY_SEPARATOR . 'public';
        $tmpSources = $scratchBase . DIRECTORY_SEPARATOR . 'src';
        mkdir($tmpPublic . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images', 0755, true);
        mkdir($tmpPublic . DIRECTORY_SEPARATOR . 'uploads', 0755, true);
        mkdir($tmpSources, 0755, true);
        file_put_contents($tmpPublic . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'demo_iphone13.svg', '<svg></svg>');

        UploadStorage::setPublicRoot($tmpPublic);
        UploadStorage::setMoveHandler(static fn(string $src, string $dest): bool => copy($src, $dest));

        try {
            // Prepare test fixture files
            $svgPath = $tmpSources . DIRECTORY_SEPARATOR . 'xss.svg';
            file_put_contents($svgPath, '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');

            $fakeJpgPath = $tmpSources . DIRECTORY_SEPARATOR . 'fake.jpg';
            file_put_contents($fakeJpgPath, "\xFF\xD8\xFF\xE0not-really-an-image");

            $fakePdfPath = $tmpSources . DIRECTORY_SEPARATOR . 'fake.pdf';
            file_put_contents($fakePdfPath, 'NOT_A_PDF_HEADER');

            $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
            $validPng1 = $tmpSources . DIRECTORY_SEPARATOR . 'valid1.png';
            $validPng2 = $tmpSources . DIRECTORY_SEPARATOR . 'valid2.png';
            $validPng3 = $tmpSources . DIRECTORY_SEPARATOR . 'valid3.png';
            file_put_contents($validPng1, $pngBytes);
            file_put_contents($validPng2, $pngBytes);
            file_put_contents($validPng3, $pngBytes);

            $validPdfPath = $tmpSources . DIRECTORY_SEPARATOR . 'evidence.pdf';
            file_put_contents($validPdfPath, "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");

            // TC-22: Reject SVG XSS, fake image header, oversize file, and fake PDF
            $svgReject = UploadStorage::storeReportImages($foundId, [
                'name'     => ['xss.svg', 'fake.jpg', 'big.png'],
                'type'     => ['image/svg+xml', 'image/jpeg', 'image/png'],
                'tmp_name' => [$svgPath, $fakeJpgPath, $validPng1],
                'error'    => [UPLOAD_ERR_OK, UPLOAD_ERR_OK, UPLOAD_ERR_OK],
                'size'     => [filesize($svgPath), filesize($fakeJpgPath), 6 * 1024 * 1024],
            ], 5);
            $fakePdfReject = UploadStorage::storeClaimEvidence($claimId, [
                'name'     => 'fake.pdf',
                'type'     => 'application/pdf',
                'tmp_name' => $fakePdfPath,
                'error'    => UPLOAD_ERR_OK,
                'size'     => filesize($fakePdfPath),
            ]);
            $svgEvidenceReject = UploadStorage::storeClaimEvidence($claimId, [
                'name'     => 'xss.svg',
                'type'     => 'image/svg+xml',
                'tmp_name' => $svgPath,
                'error'    => UPLOAD_ERR_OK,
                'size'     => filesize($svgPath),
            ]);
            $this->assert(
                'TC-22',
                'UploadStorage blocks SVG XSS, corrupt images, oversize files, and invalid PDFs',
                empty($svgReject['stored']) && count($svgReject['errors']) === 3
                    && $fakePdfReject['stored'] === null && !empty($fakePdfReject['errors'])
                    && $svgEvidenceReject['stored'] === null && !empty($svgEvidenceReject['errors']),
                'All malicious/invalid uploads rejected with errors',
                'reportErrors=' . count($svgReject['errors']) . ', fakePdfErr=' . count($fakePdfReject['errors'])
            );

            // TC-23: Store valid PNG report images up to maxTotal & valid PDF claim evidence
            $repUpload = UploadStorage::storeReportImages($foundId, [
                'name'     => ['p1.png', 'p2.png', 'p3.png'],
                'type'     => ['image/png', 'image/png', 'image/png'],
                'tmp_name' => [$validPng1, $validPng2, $validPng3],
                'error'    => [UPLOAD_ERR_OK, UPLOAD_ERR_OK, UPLOAD_ERR_OK],
                'size'     => [strlen($pngBytes), strlen($pngBytes), strlen($pngBytes)],
            ], 2);
            $dbImages = ReportImage::getByReportId($foundId);
            $evUpload = UploadStorage::storeClaimEvidence($claimId, [
                'name'     => 'receipt.pdf',
                'type'     => 'application/pdf',
                'tmp_name' => $validPdfPath,
                'error'    => UPLOAD_ERR_OK,
                'size'     => filesize($validPdfPath),
            ]);
            $dbEvidences = ClaimEvidence::getByClaimId($claimId);
            $this->assert(
                'TC-23',
                'UploadStorage stores valid PNGs (enforcing maxTotal) and valid PDF evidence',
                count($repUpload['stored']) === 2 && count($repUpload['errors']) === 1 && count($dbImages) === 2
                    && $evUpload['stored'] !== null && empty($evUpload['errors']) && count($dbEvidences) === 1
                    && file_exists($tmpPublic . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $evUpload['stored'])),
                '2 images stored (3rd rejected), 1 PDF stored',
                'imgs=' . count($repUpload['stored']) . ', errs=' . count($repUpload['errors']) . ', ev=' . ($evUpload['stored'] ?? 'null')
            );

            // TC-24: deleteStoredFile path traversal guard & ReportImage::delete physical cleanup
            $traversal1 = UploadStorage::deleteStoredFile('uploads/../assets/images/demo_iphone13.svg');
            $traversal2 = UploadStorage::deleteStoredFile('assets/images/demo_iphone13.svg');
            $demoStillExists = file_exists($tmpPublic . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'demo_iphone13.svg');
            $firstImg = $dbImages[0];
            $firstImgFullPath = $tmpPublic . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $firstImg['image_path']);
            $imgDelOk = ReportImage::delete((int)$firstImg['id']);
            $this->assert(
                'TC-24',
                'UploadStorage::deleteStoredFile prevents traversal/demo deletion and ReportImage::delete cleans disk',
                $traversal1 === false && $traversal2 === false && $demoStillExists
                    && $imgDelOk && !file_exists($firstImgFullPath) && count(ReportImage::getByReportId($foundId)) === 1,
                'Traversal & demo delete blocked; uploaded image deleted from disk & DB',
                't1=' . ($traversal1 ? 'true' : 'false') . ', demoExists=' . ($demoStillExists ? 'yes' : 'no') . ', diskGone=' . (!file_exists($firstImgFullPath) ? 'yes' : 'no')
            );
        } finally {
            UploadStorage::setMoveHandler(null);
            UploadStorage::setPublicRoot(null);
            // Clean up scratch upload test dir
            $it = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($scratchBase, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($it as $fileInfo) {
                $fileInfo->isDir() ? @rmdir($fileInfo->getPathname()) : @unlink($fileInfo->getPathname());
            }
            @rmdir($scratchBase);
        }

        // ------------------------------------------------------------
        // Slice 4: Notification, User, Category, Location (TC-25 .. TC-26)
        // ------------------------------------------------------------

        // TC-25: Notification CRUD & cross-user markRead guard
        $baselineUnread = Notification::unreadCount($userId);
        $notif1 = Notification::createForUser(
            $userId,
            'claim_submitted',
            'Klaim Baru Masuk',
            'Ada pengajuan klaim baru untuk barang temuan Anda.',
            '/item.php?id=' . $foundId,
            $foundId,
            $claimId
        );
        $notif2 = Notification::createForUser(
            $userId,
            'info',
            'Laporan Terbit',
            'Laporan Anda telah dipublikasikan.'
        );
        $unreadBefore = Notification::unreadCount($userId);
        $listForUser = Notification::getForUser($userId, 1);
        $idorMark = Notification::markRead($notif1, $claimantId);
        $ownerMark = Notification::markRead($notif1, $userId);
        $alreadyReadMark = Notification::markRead($notif1, $userId);
        $unreadMid = Notification::unreadCount($userId);
        $markAllOk = Notification::markAllRead($userId);
        $unreadAfter = Notification::unreadCount($userId);
        $this->assert(
            'TC-25',
            'Notification CRUD enforces ownership on markRead and handles already-read rows',
            $notif1 > 0 && $notif2 > 0 && $unreadBefore === ($baselineUnread + 2) && count($listForUser) === 1
                && $idorMark === false && $ownerMark === true && $alreadyReadMark === true
                && $unreadMid === ($baselineUnread + 1) && $markAllOk === true && $unreadAfter === 0,
            'unread +2 -> +1 -> 0, cross-user markRead=false, repeat markRead=true',
            "base={$baselineUnread}, before={$unreadBefore}, mid={$unreadMid}, after={$unreadAfter}, idor=" . ($idorMark ? 'true' : 'false')
        );

        // TC-26: User null phone & toggleActive guards, Category & Location helpers
        User::update($userId, ['phone' => '08123456789']);
        User::update($userId, ['phone' => null]);
        $userAfterPhoneClear = User::findById($userId);
        $selfToggle = User::toggleActive($adminId, $adminId);
        $lastAdminToggle = User::toggleActive($adminId, null);
        $studentToggleOff = User::toggleActive($claimantId, $adminId);
        $studentToggleOn = User::toggleActive($claimantId, $adminId);

        $slugTest = Category::generateSlug('  Elektronik & Gadget!  ');
        $foundCat = Category::findByNameOrSlug('Elektronik Test', 'other-slug');
        $foundCatExcluded = Category::findByNameOrSlug('Elektronik Test', 'elektronik-test', $catId);
        $catExists = Category::exists($catId) && !Category::exists(999999);

        $loc2Id = Location::create(['name' => 'GKB Ruang 101', 'building' => 'Gedung B']);
        $foundLoc = Location::findByName('Perpustakaan Test');
        $buildings = Location::getDistinctBuildings();
        $locExists = Location::exists($loc2Id) && !Location::exists(999999);
        $this->assert(
            'TC-26',
            'User phone nulling & toggleActive guards; Category & Location lookup/existence helpers',
            $userAfterPhoneClear['phone'] === null
                && $selfToggle['ok'] === false && $lastAdminToggle['ok'] === false
                && $studentToggleOff['ok'] === true && $studentToggleOff['is_active'] === 0
                && $studentToggleOn['ok'] === true && $studentToggleOn['is_active'] === 1
                && $slugTest === 'elektronik-gadget' && $foundCat !== null && $foundCatExcluded === null && $catExists
                && $foundLoc !== null && count($buildings) >= 2 && $locExists,
            'Phone cleared, admin self/last guard works, slug/lookup/exists work',
            "phone=" . var_export($userAfterPhoneClear['phone'], true) . ", slug={$slugTest}, buildings=" . count($buildings)
        );

        // ------------------------------------------------------------
        // Slice 5: Report, StatusHistory & Claim Hardening (TC-27 .. TC-32)
        // ------------------------------------------------------------

        // TC-27: Report::search public scope blocks non-public statuses, supports building/date/sort, and admin scope sees all
        $hiddenPendingId = Report::create([
            'user_id'         => $userId,
            'category_id'     => $catId,
            'location_id'     => $loc2Id,
            'report_type'     => 'found',
            'title'           => 'Rahasia Pending Review Item',
            'description'     => 'Barang temuan menunggu moderasi admin.',
            'brand'           => '',
            'color'           => '',
            'private_details' => '',
            'event_date'      => '2026-11-22',
            'event_time'      => '',
            'status'          => 'pending_review',
        ]);
        $publicLeakAttempt = Report::search(['status' => 'pending_review']);
        $publicLeakIds = array_column($publicLeakAttempt['items'], 'id');
        $adminSearch = Report::search(['scope' => 'admin', 'status' => 'pending_review', 'building' => 'Gedung B', 'date_from' => 'bad-date']);
        $adminIds = array_column($adminSearch['items'], 'id');
        $buildingFilter = Report::search(['building' => 'Gedung A', 'sort' => 'title_asc', 'date_from' => '2026-11-19', 'date_to' => '2026-11-21']);
        $this->assert(
            'TC-27',
            'Report::search enforces public scope, supports building/date/sort, and admin scope accesses pending_review',
            !in_array($hiddenPendingId, array_map('intval', $publicLeakIds), true)
                && in_array($hiddenPendingId, array_map('intval', $adminIds), true)
                && $buildingFilter['total'] >= 1,
            'pending_review blocked in public scope, visible in admin scope, building/date filters work',
            'pubCount=' . count($publicLeakIds) . ', adminCount=' . count($adminIds) . ', bldTotal=' . $buildingFilter['total']
        );

        // TC-28: Report::create/update normalize empty strings to null & getByUser includes location_building
        $createdHidden = Report::findById($hiddenPendingId, true);
        Report::update($hiddenPendingId, [
            'category_id'     => $catId,
            'location_id'     => $loc2Id,
            'title'           => 'Rahasia Pending Review Item',
            'description'     => 'Deskripsi diperbarui.',
            'brand'           => '',
            'color'           => '   ',
            'private_details' => '',
            'event_date'      => '2026-11-22',
            'event_time'      => '',
        ]);
        $updatedHidden = Report::findById($hiddenPendingId, true);
        $userReports = Report::getByUser($userId);
        $this->assert(
            'TC-28',
            'Report::create/update normalize empty optional strings to null & getByUser returns location_building',
            $createdHidden['event_time'] === null && $createdHidden['brand'] === null
                && $updatedHidden['event_time'] === null && $updatedHidden['color'] === null && $updatedHidden['private_details'] === null
                && !empty($userReports) && array_key_exists('location_building', $userReports[0]) && !empty($userReports[0]['primary_image']),
            'Optional empty fields stored as NULL; getByUser has location_building & primary_image',
            'time=' . var_export($updatedHidden['event_time'], true) . ', bld=' . ($userReports[0]['location_building'] ?? 'missing')
        );

        // TC-29: StatusHistory::getRecentPublic omits non-public reports & getFiltered paginates
        $recentPub = StatusHistory::getRecentPublic(20);
        $recentPubReportIds = array_map('intval', array_column($recentPub, 'report_id'));
        $filteredHistory = StatusHistory::getFiltered(['status' => 'pending_review'], 1, 10);
        $this->assert(
            'TC-29',
            'StatusHistory::getRecentPublic omits pending_review reports and getFiltered supports filtering/pagination',
            !in_array($hiddenPendingId, $recentPubReportIds, true)
                && $filteredHistory['total'] >= 1 && $filteredHistory['items'][0]['new_status'] === 'pending_review',
            'pending_review excluded from getRecentPublic, included in getFiltered',
            'pubHistCount=' . count($recentPub) . ', filteredTotal=' . $filteredHistory['total']
        );

        // TC-30: Claim::submit guards (self-claim, lost target, closed, duplicate, IDOR related_lost_report_id) & atomic success
        $claimTargetId = Report::create([
            'user_id'     => $userId,
            'category_id' => $catId,
            'location_id' => $locId,
            'report_type' => 'found',
            'title'       => 'Tumbler Corkcicle Hitam',
            'description' => 'Ditemukan di meja perpustakaan lantai 2.',
            'brand'       => 'Corkcicle',
            'color'       => 'Hitam',
            'event_date'  => '2026-11-23',
            'status'      => 'published',
        ]);
        $thirdUserId = User::create([
            'full_name' => 'Siti Third',
            'email'     => 'siti_third@titiktemu.test',
            'password'  => 'siti1234',
            'role'      => 'student',
        ]);
        $selfClaimRes = Claim::submit($claimTargetId, $userId, 'Ini barang saya sendiri yang saya laporkan ditemukan.');
        $lostTargetRes = Claim::submit($lostId, $claimantId, 'Mencoba klaim laporan barang hilang bukan temuan.');
        $closedTargetRes = Claim::submit($foundId, $thirdUserId, 'Mencoba klaim barang yang sudah dikembalikan.');
        $idorLostRes = Claim::submit($claimTargetId, $claimantId, 'Mencoba menautkan laporan hilang milik user lain.', $lostId);

        $unreadAdminBefore = Notification::unreadCount($adminId);
        $unreadOwnerBefore = Notification::unreadCount($userId);

        // Atomic submit with valid evidence PDF (no double ClaimEvidence)
        $scratchClaim = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'claim_test_' . bin2hex(random_bytes(4));
        $tmpClaimPub = $scratchClaim . DIRECTORY_SEPARATOR . 'public';
        $tmpClaimSrc = $scratchClaim . DIRECTORY_SEPARATOR . 'src';
        mkdir($tmpClaimPub . DIRECTORY_SEPARATOR . 'uploads', 0755, true);
        mkdir($tmpClaimSrc, 0755, true);
        $claimPdf = $tmpClaimSrc . DIRECTORY_SEPARATOR . 'bukti.pdf';
        file_put_contents($claimPdf, "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF");
        $claimPng = $tmpClaimSrc . DIRECTORY_SEPARATOR . 'foto.png';
        file_put_contents($claimPng, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));

        UploadStorage::setPublicRoot($tmpClaimPub);
        UploadStorage::setMoveHandler(static fn(string $src, string $dest): bool => copy($src, $dest));

        try {
            $submitOkRes = Claim::submit(
                $claimTargetId,
                $claimantId,
                'Tumbler ini milik saya ada stiker inisial B di bawah tutup.',
                null,
                [
                    'name'     => 'bukti.pdf',
                    'type'     => 'application/pdf',
                    'tmp_name' => $claimPdf,
                    'error'    => UPLOAD_ERR_OK,
                    'size'     => filesize($claimPdf),
                ]
            );
            $dupSubmitRes = Claim::submit($claimTargetId, $claimantId, 'Mengajukan klaim ganda untuk barang yang sama.');
            $claimTargetAfter = Report::findById($claimTargetId, true);
            $evRows = $submitOkRes['claim_id'] ? ClaimEvidence::getByClaimId($submitOkRes['claim_id']) : [];

            $this->assert(
                'TC-30',
                'Claim::submit enforces eligibility/IDOR/duplicate guards, stores 1 evidence, transitions status, and notifies owner/admin',
                $selfClaimRes['ok'] === false && $lostTargetRes['ok'] === false
                    && $closedTargetRes['ok'] === false && $idorLostRes['ok'] === false
                    && $submitOkRes['ok'] === true && $dupSubmitRes['ok'] === false
                    && $claimTargetAfter['status'] === 'claim_pending' && count($evRows) === 1
                    && Notification::unreadCount($adminId) > $unreadAdminBefore
                    && Notification::unreadCount($userId) > $unreadOwnerBefore,
                'Invalid claims blocked; valid claim persisted once with notifications',
                'submitOk=' . ($submitOkRes['ok'] ? 'true' : ($submitOkRes['error'] ?? 'false')) . ', evCount=' . count($evRows)
            );

            // TC-31: Claim::cancelByClaimant & competing claims behavior + Report::deleteWithFiles cleanup
            $competingRes = Claim::submit($claimTargetId, $thirdUserId, 'Ini juga mungkin tumbler saya warna hitam polos.');
            $cancelWrongUser = Claim::cancelByClaimant((int)$submitOkRes['claim_id'], $thirdUserId);
            $cancelFirst = Claim::cancelByClaimant((int)$submitOkRes['claim_id'], $claimantId);
            $afterFirstCancel = Report::findById($claimTargetId, true);
            $cancelSecond = Claim::cancelByClaimant((int)$competingRes['claim_id'], $thirdUserId);
            $afterSecondCancel = Report::findById($claimTargetId, true);

            // Attach image & test deleteWithFiles
            $imgUp = UploadStorage::storeReportImages($claimTargetId, [
                'name'     => 'foto.png',
                'type'     => 'image/png',
                'tmp_name' => $claimPng,
                'error'    => UPLOAD_ERR_OK,
                'size'     => filesize($claimPng),
            ], 5);
            $storedImgPath = $tmpClaimPub . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $imgUp['stored'][0]);
            $storedEvPath = $tmpClaimPub . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $evRows[0]['file_path']);
            $delReportOk = Report::deleteWithFiles($claimTargetId);

            $this->assert(
                'TC-31',
                'Claim::cancelByClaimant reverts report only when 0 pending claims remain; Report::deleteWithFiles cleans disk',
                $cancelWrongUser['ok'] === false && $cancelFirst['ok'] === true
                    && $afterFirstCancel['status'] === 'claim_pending'
                    && $cancelSecond['ok'] === true && $afterSecondCancel['status'] === 'published'
                    && $delReportOk && Report::findById($claimTargetId, true) === null
                    && !file_exists($storedImgPath) && !file_exists($storedEvPath),
                'Status stays claim_pending while competing pending exists, reverts at 0, deleteWithFiles cleans files',
                'after1=' . $afterFirstCancel['status'] . ', after2=' . $afterSecondCancel['status']
            );
        } finally {
            UploadStorage::setMoveHandler(null);
            UploadStorage::setPublicRoot(null);
            $it = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($scratchClaim, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($it as $fileInfo) {
                $fileInfo->isDir() ? @rmdir($fileInfo->getPathname()) : @unlink($fileInfo->getPathname());
            }
            @rmdir($scratchClaim);
        }

        // TC-32: Claim::approve() rejects competing claims, logs real old_status, verifies related_lost ownership, and reject() reverts status
        $multiFoundId = Report::create([
            'user_id'     => $userId,
            'category_id' => $catId,
            'location_id' => $locId,
            'report_type' => 'found',
            'title'       => 'Payung Lipat Navy',
            'description' => 'Ditemukan di lobi gedung utama.',
            'event_date'  => '2026-11-24',
            'status'      => 'published',
        ]);
        $forgedLostId = Report::create([
            'user_id'     => $thirdUserId,
            'category_id' => $catId,
            'location_id' => $locId,
            'report_type' => 'lost',
            'title'       => 'Payung Milik Orang Lain',
            'description' => 'Laporan hilang milik Siti.',
            'event_date'  => '2026-11-24',
            'status'      => 'pending_review',
        ]);
        // Submit claim by claimantId & competing claim by thirdUserId
        $c1 = Claim::submit($multiFoundId, $claimantId, 'Payung ini milik saya ada gagang kayu cokelat.');
        $c2 = Claim::submit($multiFoundId, $thirdUserId, 'Payung lipat warna navy milik saya tertinggal.');
        // Reject c2 first, verify report stays claim_pending
        $rejectC2 = Claim::reject((int)$c2['claim_id'], $adminId, null);
        $afterRejC2 = Report::findById($multiFoundId, true);
        // Create another competing claim c3 and a forged-related-lost claim c4 via Claim::create to verify approve() defense-in-depth
        $c3 = Claim::submit($multiFoundId, $thirdUserId, 'Saya ajukan ulang klaim payung lipat navy.');
        // Link forgedLostId (owned by thirdUserId) on claimantId's claim in DB to test defense-in-depth in approve()
        $this->pdo->prepare('UPDATE claims SET related_lost_report_id = ? WHERE id = ?')->execute([$forgedLostId, $c1['claim_id']]);
        $unreadThirdBefore = Notification::unreadCount($thirdUserId);
        $approveC1 = Claim::approve((int)$c1['claim_id'], $adminId, 'Cocok dengan ciri gagang kayu');
        $c3After = Claim::findById((int)$c3['claim_id']);
        $forgedLostAfter = Report::findById($forgedLostId, true);
        $this->assert(
            'TC-32',
            'Claim::approve rejects competing claims, notifies claimants, and refuses unowned related_lost_report_id',
            $rejectC2 === true && $afterRejC2['status'] === 'claim_pending'
                && $approveC1 === true && $c3After['status'] === 'rejected'
                && $forgedLostAfter['status'] === 'pending_review'
                && Notification::unreadCount($thirdUserId) > $unreadThirdBefore,
            'Competing claim rejected + notified, forged lost report untouched',
            'c3=' . $c3After['status'] . ', forgedLost=' . $forgedLostAfter['status']
        );

        // ------------------------------------------------------------
        // Slice 6: ItemMatcher Service (TC-33 .. TC-34)
        // ------------------------------------------------------------

        $catMatchId = Category::create(['name' => 'Dompet & Tas Test', 'slug' => 'dompet-tas-test']);
        $locBuildingA2 = Location::create(['name' => 'Selasar Gedung A', 'building' => 'Gedung A']);

        $matchLostId = Report::create([
            'user_id'     => $userId,
            'category_id' => $catMatchId,
            'location_id' => $locId,
            'report_type' => 'lost',
            'title'       => 'Dompet Kulit Eiger Hitam',
            'description' => 'Dompet hilang di meja baca perpustakaan.',
            'brand'       => 'Eiger',
            'color'       => 'Hitam',
            'event_date'  => '2026-11-25',
            'status'      => 'published',
        ]);
        $matchFoundHighId = Report::create([
            'user_id'         => $claimantId,
            'category_id'     => $catMatchId,
            'location_id'     => $locId,
            'report_type'     => 'found',
            'title'           => 'Wallet Kulit Eiger',
            'description'     => 'Ditemukan di area meja baca.',
            'brand'           => 'Eiger',
            'color'           => 'Hitam Pekat',
            'private_details' => 'Ada stiker rahasia dalam saku',
            'event_date'      => '2026-11-25',
            'status'          => 'published',
        ]);
        $matchFoundBuildingId = Report::create([
            'user_id'     => $thirdUserId,
            'category_id' => $catMatchId,
            'location_id' => $locBuildingA2,
            'report_type' => 'found',
            'title'       => 'Dompet Hitam Polos',
            'description' => 'Ditemukan di selasar.',
            'color'       => 'Hitam',
            'event_date'  => '2026-11-23',
            'status'      => 'claim_pending',
        ]);
        // Must be excluded: own report, pending_review report, low-score unrelated report
        Report::create([
            'user_id'     => $userId,
            'category_id' => $catMatchId,
            'location_id' => $locId,
            'report_type' => 'found',
            'title'       => 'Dompet Kulit Eiger Hitam Milik Sendiri',
            'description' => 'Sama persis tapi milik sendiri.',
            'brand'       => 'Eiger',
            'color'       => 'Hitam',
            'event_date'  => '2026-11-25',
            'status'      => 'published',
        ]);
        Report::create([
            'user_id'     => $thirdUserId,
            'category_id' => $catMatchId,
            'location_id' => $locId,
            'report_type' => 'found',
            'title'       => 'Dompet Eiger Pending',
            'description' => 'Masih pending review.',
            'brand'       => 'Eiger',
            'color'       => 'Hitam',
            'event_date'  => '2026-11-25',
            'status'      => 'pending_review',
        ]);
        Report::create([
            'user_id'     => $thirdUserId,
            'category_id' => $catId,
            'location_id' => $loc2Id,
            'report_type' => 'found',
            'title'       => 'Kalkulator Ilmiah Casio',
            'description' => 'Kalkulator warna abu-abu.',
            'brand'       => 'Casio',
            'color'       => 'Abu',
            'event_date'  => '2026-10-01',
            'status'      => 'published',
        ]);

        $matchSource = Report::findById($matchLostId, true);
        $matches = ItemMatcher::findMatchesForReport($matchSource, 5);
        $matchIds = array_map('intval', array_column($matches, 'id'));
        $top = $matches[0] ?? null;
        $second = $matches[1] ?? null;

        $this->assert(
            'TC-33',
            'ItemMatcher ranks opposite-type active public matches with synonyms, hides private_details, and excludes own/non-public/low-score',
            count($matches) === 2
                && $matchIds === [$matchFoundHighId, $matchFoundBuildingId]
                && $top !== null && !isset($top['private_details'])
                && $top['match_score'] > $second['match_score']
                && in_array('Kategori sama', $top['match_reasons'], true)
                && in_array('Lokasi sama', $top['match_reasons'], true)
                && in_array('Merek cocok', $top['match_reasons'], true)
                && in_array('Kata kunci cocok', $top['match_reasons'], true)
                && in_array('Tanggal kejadian sama', $top['match_reasons'], true),
            'Exact 2 ranked matches returned without private_details',
            'count=' . count($matches) . ', ids=' . implode(',', $matchIds) . ', topScore=' . ($top['match_score'] ?? 0)
        );

        $this->assert(
            'TC-34',
            'ItemMatcher awards building and date-proximity reasons and normalizes placeholder image',
            $second !== null
                && in_array('Gedung sama', $second['match_reasons'], true)
                && in_array('Waktu kejadian berdekatan', $second['match_reasons'], true)
                && $second['primary_image'] === 'assets/images/placeholder.svg',
            'Building & date proximity reasons + placeholder image present',
            'reasons=' . implode('|', $second['match_reasons'] ?? [])
        );

        // ------------------------------------------------------------
        // Slice 7: Campus 3D & Interactive Indoor Map (TC-35 .. TC-38)
        // ------------------------------------------------------------

        $seedSummary = CampusMapSeeder::seed($this->pdo);
        $overview = CampusMap::getOverviewPayload();
        $bCodes = array_column($overview['buildings'], 'code');
        $k2Floors = $overview['buildings'][0]['floors'] ?? [];
        $nonConfirmed = array_filter($k2Floors, static fn($fl) => $fl['source_status'] !== 'confirmed');

        $this->assert(
            'TC-35',
            'CampusMapSeeder initializes Gedung 2 Kampus K (12 floors) cleanly without placeholder statuses',
            $seedSummary['buildings'] === 1
                && $seedSummary['floors'] === 12
                && $seedSummary['rooms'] > 120
                && $bCodes === ['K2']
                && count($k2Floors) === 12
                && count($nonConfirmed) === 0,
            'K2 building, 12 confirmed floors, >120 rooms',
            'buildings=' . implode(',', $bCodes) . ', floors=' . count($k2Floors) . ', rooms=' . $seedSummary['rooms']
        );

        $classCountsConsistent = true;
        foreach ([4, 5, 7, 8, 9, 10, 11] as $stdFl) {
            $flData = CampusMap::getFloorPlan('K2', $stdFl);
            $cls = array_values(array_filter($flData['rooms'] ?? [], static fn($r) => $r['category'] === 'classroom'));
            $stairs = array_values(array_filter($flData['rooms'] ?? [], static fn($r) => $r['category'] === 'staircase'));
            $westCls = array_filter($cls, static fn($r) => ($r['geometry']['x'] ?? 0) === 405);
            $eastCls = array_filter($cls, static fn($r) => ($r['geometry']['x'] ?? 0) === 745);
            if (count($cls) !== 9 || count($westCls) !== 4 || count($eastCls) !== 5 || count($stairs) !== 2) {
                $classCountsConsistent = false;
            }
        }
        $lt6 = CampusMap::getFloorPlan('K2', 6);
        $lt6Cls = array_values(array_filter($lt6['rooms'] ?? [], static fn($r) => $r['category'] === 'classroom'));
        $lt6Codes = array_column($lt6['rooms'] ?? [], 'room_code');
        $lt6Stairs = array_values(array_filter($lt6['rooms'] ?? [], static fn($r) => $r['category'] === 'staircase'));
        $lt3 = CampusMap::getFloorPlan('K2', 3);
        $lt3Codes = array_column($lt3['rooms'] ?? [], 'room_code');
        $lt3Cls = array_values(array_filter($lt3['rooms'] ?? [], static fn($r) => $r['category'] === 'classroom'));
        $lt3Stairs = array_values(array_filter($lt3['rooms'] ?? [], static fn($r) => $r['category'] === 'staircase'));

        $this->assert(
            'TC-36',
            'Floors 4-11 (excl. 6) enforce 4W/5E+SE stair; Floor 3 & Floor 6 share open mid-East Bridge [460..660] + SE Stair schema',
            $classCountsConsistent
                && count($lt6Cls) === 8
                && in_array('K2-6JMB', $lt6Codes, true)
                && in_array('K2-608', $lt6Codes, true)
                && in_array('K2-609', $lt6Codes, true)
                && count($lt6Stairs) === 2
                && count($lt3Cls) === 0
                && in_array('K2-3JMB', $lt3Codes, true)
                && in_array('K2-3SEK', $lt3Codes, true)
                && in_array('K2-3LIB', $lt3Codes, true)
                && in_array('K2-3PRK', $lt3Codes, true)
                && in_array('K2-3MSH', $lt3Codes, true)
                && count($lt3Stairs) === 2,
            '4-11(excl 6)=4W+5E+2 stairs; Lt6=Bridge+8 classes+2 stairs; Lt3=0 classes+Bridge+2 stairs+Sekdos/Perpus/Praktikum/Musholla',
            'consistent=' . ($classCountsConsistent ? 'yes' : 'no') . ', lt6Cls=' . count($lt6Cls) . ', lt3Stairs=' . count($lt3Stairs)
        );

        $lt1 = CampusMap::getFloorPlan('K2', 1);
        $lt2 = CampusMap::getFloorPlan('K2', 2);
        $lt4 = CampusMap::getFloorPlan('K2', 4);
        $lt12 = CampusMap::getFloorPlan('K2', 12);
        $lt1Codes = array_column($lt1['rooms'] ?? [], 'room_code');
        $lt1ByCode = array_column($lt1['rooms'] ?? [], null, 'room_code');
        $lt2ByCode = array_column($lt2['rooms'] ?? [], null, 'room_code');
        $lt2Void = $lt2ByCode['K2-2VOID'] ?? null;
        $lt12ByCode = array_column($lt12['rooms'] ?? [], null, 'room_code');
        $lt12Aud = $lt12ByCode['K2-1201'] ?? null;
        $lt12Stage = $lt12ByCode['K2-1202'] ?? null;
        $lt12T3 = $lt12ByCode['K2-12T3'] ?? null;
        $lt12Doors = $lt12['geometry']['doors'] ?? [];
        $lt12AudDoor = array_filter($lt12Doors, static fn($d) => (int) ($d['x'] ?? 0) === 405 && (int) ($d['y'] ?? 0) === 455);

        $lt1StairWin = null;
        $lt1CorrWin = null;
        foreach (($lt1['geometry']['windows'] ?? []) as $win) {
            if (($win['label'] ?? '') === 'Kaca Tangga') {
                $lt1StairWin = $win;
            }
            if (($win['kind'] ?? '') === 'interior_window') {
                $lt1CorrWin = $win;
            }
        }
        $lt4EastFlush = true;
        foreach (($lt4['rooms'] ?? []) as $r4) {
            $g4 = $r4['geometry'] ?? [];
            if (($g4['x'] ?? 0) >= 600 && (($g4['x'] ?? 0) + ($g4['w'] ?? 0)) !== 940) {
                $lt4EastFlush = false;
            }
        }

        $r2105 = $lt1ByCode['2105'] ?? null;
        $r1T1 = $lt1ByCode['K2-1T1'] ?? null;
        $r1T2 = $lt1ByCode['K2-1T2'] ?? null;
        $r202 = $lt2ByCode['K2-202'] ?? null;
        $lt1LobbyDoors = array_filter(
            $lt1['geometry']['doors'] ?? [],
            static fn($d) => (int) ($d['y'] ?? 0) === 385 && (int) ($d['x'] ?? 0) >= 580
        );

        $this->assert(
            'TC-37',
            'Lt1 Toilet-2105 gap + corridor window + 2 Lobby doors + continuous Tangga-Security wall; Lt2 corner join + Void dashed railing; Lt4 class ahead of stairs (L)',
            !empty($lt1['geometry']['footprintPolygon'])
                && !empty($lt1['geometry']['outdoorLot'])
                && !empty($lt1['geometry']['liftFacingDoors'])
                && ($lt1StairWin['side'] ?? '') === 'south'
                && (int) ($lt1StairWin['y1'] ?? 0) === 535
                && $lt1CorrWin !== null
                && count($lt1LobbyDoors) === 2
                && !in_array('K2-1ST2', $lt1Codes, true)
                && $r2105 !== null && $r1T2 !== null
                && (($r2105['geometry']['x'] ?? 0) - (($r1T2['geometry']['x'] ?? 0) + ($r1T2['geometry']['w'] ?? 0))) >= 60
                && (($r2105['geometry']['y'] ?? 0) + ($r2105['geometry']['h'] ?? 0)) === 385
                && ($r1T1['geometry']['w'] ?? 0) >= 120 && ($r1T1['metadata']['gender'] ?? '') === 'male'
                && ($r1T2['geometry']['w'] ?? 0) >= 120 && ($r1T2['metadata']['gender'] ?? '') === 'female'
                && $r202 !== null && ($r202['geometry']['x'] ?? 0) === 405 && ($r202['geometry']['w'] ?? 0) === 160
                && count($lt2['geometry']['railings'] ?? []) >= 1
                && $lt4EastFlush
                && count($lt4['geometry']['windows'] ?? []) >= 6
                && ($lt3['geometry']['skybridge']['side'] ?? '') === 'east'
                && (int) ($lt3['geometry']['skybridge']['y'] ?? 0) === 460
                && ($lt6['geometry']['skybridge']['side'] ?? '') === 'east'
                && (int) ($lt6['geometry']['skybridge']['y'] ?? 0) === 460
                && $lt2Void !== null && !empty($lt2Void['metadata']['is_void'])
                && $lt12Aud !== null && ($lt12Aud['geometry']['x'] ?? 0) === 405 && ($lt12Aud['geometry']['w'] ?? 0) === 535
                && $lt12Stage !== null && $lt12Stage['category'] === 'stage' && ($lt12Stage['geometry']['x'] ?? 0) === 405 && ($lt12Stage['geometry']['w'] ?? 0) === 535
                && $lt12T3 !== null && count($lt12AudDoor) === 1
                && !in_array('K2-12FOY', array_keys($lt12ByCode), true),
            'Lt1 gap>=60+win+2doors; Lt2 x=405,w=160+railing; Lt4 L-wall ahead of stairs + windows>=6; Lt12 Panggung',
            'gap2105=' . (($r2105['geometry']['x'] ?? 0) - (($r1T2['geometry']['x'] ?? 0) + ($r1T2['geometry']['w'] ?? 0)))
                . ', corrWin=' . ($lt1CorrWin ? 'ok' : 'missing')
                . ', lobbyDoors=' . count($lt1LobbyDoors)
                . ', lt2Rail=' . count($lt2['geometry']['railings'] ?? [])
                . ', lt4win=' . count($lt4['geometry']['windows'] ?? [])
        );

        $resPanggung = CampusMap::searchRooms('panggung');
        $resPerpus = CampusMap::searchRooms('perpus');
        $resPraktikum = CampusMap::searchRooms('praktikum');
        $resVoid = CampusMap::searchRooms('void');
        $res2305 = CampusMap::searchRooms('2305');
        $this->assert(
            'TC-38',
            'CampusMap::searchRooms locates Panggung, Perpus, Praktikum, Void Atrium, and Ruangan 2305 across Gedung 2 floors',
            !empty($resPanggung) && $resPanggung[0]['room_code'] === 'K2-1202'
                && !empty($resPerpus) && $resPerpus[0]['room_code'] === 'K2-3LIB'
                && !empty($resPraktikum) && $resPraktikum[0]['room_code'] === 'K2-3PRK'
                && !empty($resVoid) && $resVoid[0]['room_code'] === 'K2-2VOID'
                && !empty($res2305) && (int)$res2305[0]['floor_number'] === 3,
            'panggung->K2-1202, perpus->K2-3LIB, praktikum->K2-3PRK, void->K2-2VOID, 2305->Lt3',
            'panggung=' . count($resPanggung) . ', perpus=' . count($resPerpus) . ', prk=' . count($resPraktikum) . ', void=' . count($resVoid)
        );

        // Summary
        echo "\n============================================================\n";
        echo " Test Summary: {$this->passed} Passed, {$this->failed} Failed\n";
        echo " Success Rate: " . round(($this->passed / ($this->passed + $this->failed)) * 100, 1) . "%\n";
        echo "============================================================\n";

        if ($this->failed > 0) {
            exit(1);
        }
    }

    public function getResults(): array
    {
        return $this->results;
    }
}

$suite = new TestSuite();
$suite->runAll();
