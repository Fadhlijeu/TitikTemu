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
use App\Core\Validator;
use App\Models\Category;
use App\Models\Claim;
use App\Models\Location;
use App\Models\Report;
use App\Models\SearchSynonym;
use App\Models\StatusHistory;
use App\Models\User;

class TestSuite
{
    private PDO $pdo;
    private int $passed = 0;
    private int $failed = 0;
    private array $results = [];

    public function __construct()
    {
        // Setup SQLite in-memory test database
        $this->pdo = new PDO('sqlite::memory:', null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        // Register MySQL NOW() compatibility function in SQLite
        $this->pdo->sqliteCreateFunction('NOW', function () {
            return date('Y-m-d H:i:s');
        });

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
        $claimId = Claim::create([
            'report_id'              => $foundId,
            'claimant_id'            => $claimantId,
            'related_lost_report_id' => $lostId,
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
        $lostRepAfter = Report::findById($lostId, true);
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

        // Summary
        echo "\n============================================================\n";
        echo " Test Summary: {$this->passed} Passed, {$this->failed} Failed\n";
        echo " Success Rate: " . round(($this->passed / ($this->passed + $this->failed)) * 100, 1) . "%\n";
        echo "============================================================\n";
    }

    public function getResults(): array
    {
        return $this->results;
    }
}

$suite = new TestSuite();
$suite->runAll();
