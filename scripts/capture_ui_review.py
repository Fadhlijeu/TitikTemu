import os
import time
from playwright.sync_api import sync_playwright

OUTPUT_DIR = os.path.abspath("docs/ui-review")
os.makedirs(OUTPUT_DIR, exist_ok=True)
BASE_URL = "http://127.0.0.1:8000"

def capture():
    with sync_playwright() as p:
        browser = p.chromium.launch(channel="chrome", headless=True)

        # ----------------------------------------------------
        # 1. Public Overview - Desktop (1440x900)
        # ----------------------------------------------------
        desktop_ctx = browser.new_context(viewport={"width": 1440, "height": 900})
        page = desktop_ctx.new_page()
        page.goto(f"{BASE_URL}/", wait_until="networkidle")
        time.sleep(0.5)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "landing_desktop.png"), full_page=False)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "landing_full_desktop.png"), full_page=True)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "public_overview_desktop.png"), full_page=False)
        print("Captured: landing_desktop.png / public_overview_desktop.png")

        # ----------------------------------------------------
        # 2. Public Overview - Mobile (390x844)
        # ----------------------------------------------------
        mobile_ctx = browser.new_context(viewport={"width": 390, "height": 844}, is_mobile=True)
        m_page = mobile_ctx.new_page()
        m_page.goto(f"{BASE_URL}/", wait_until="networkidle")
        time.sleep(0.5)
        m_page.screenshot(path=os.path.join(OUTPUT_DIR, "landing_mobile.png"), full_page=False)
        m_page.screenshot(path=os.path.join(OUTPUT_DIR, "public_overview_mobile.png"), full_page=False)
        print("Captured: landing_mobile.png / public_overview_mobile.png")

        # ----------------------------------------------------
        # 3. Browse Items - Desktop (1440x900)
        # ----------------------------------------------------
        page.goto(f"{BASE_URL}/browse.php", wait_until="networkidle")
        time.sleep(0.5)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "browse_desktop.png"), full_page=False)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "browse_items_desktop.png"), full_page=False)
        print("Captured: browse_desktop.png / browse_items_desktop.png")

        # ----------------------------------------------------
        # 4. Browse Items - Mobile (390x844)
        # ----------------------------------------------------
        m_page.goto(f"{BASE_URL}/browse.php", wait_until="networkidle")
        time.sleep(0.5)
        m_page.screenshot(path=os.path.join(OUTPUT_DIR, "browse_mobile.png"), full_page=False)
        m_page.screenshot(path=os.path.join(OUTPUT_DIR, "browse_items_mobile.png"), full_page=False)
        print("Captured: browse_mobile.png / browse_items_mobile.png")

        # Item Detail - Mobile
        m_page.goto(f"{BASE_URL}/item.php?id=1", wait_until="networkidle")
        time.sleep(0.5)
        m_page.screenshot(path=os.path.join(OUTPUT_DIR, "item_detail_mobile.png"), full_page=False)
        print("Captured: item_detail_mobile.png")

        # ----------------------------------------------------
        # 5. Student Dashboard - Desktop (1440x900)
        # ----------------------------------------------------
        student_ctx = browser.new_context(viewport={"width": 1440, "height": 900})
        s_page = student_ctx.new_page()
        s_page.goto(f"{BASE_URL}/login.php", wait_until="networkidle")
        s_page.fill("#login-email", "student@titiktemu.test")
        s_page.fill("#login-password", "student123")
        s_page.locator("button[type='submit']").click()
        s_page.wait_for_load_state("networkidle")
        time.sleep(0.5)
        s_page.screenshot(path=os.path.join(OUTPUT_DIR, "student_dashboard_desktop.png"), full_page=False)
        print("Captured: student_dashboard_desktop.png")

        # ----------------------------------------------------
        # 6. Student Dashboard - Mobile (390x844)
        # ----------------------------------------------------
        student_m_ctx = browser.new_context(viewport={"width": 390, "height": 844}, is_mobile=True)
        sm_page = student_m_ctx.new_page()
        sm_page.goto(f"{BASE_URL}/login.php", wait_until="networkidle")
        sm_page.fill("#login-email", "student@titiktemu.test")
        sm_page.fill("#login-password", "student123")
        sm_page.locator("button[type='submit']").click()
        sm_page.wait_for_load_state("networkidle")
        time.sleep(0.5)
        sm_page.screenshot(path=os.path.join(OUTPUT_DIR, "student_dashboard_mobile.png"), full_page=False)
        print("Captured: student_dashboard_mobile.png")

        # ----------------------------------------------------
        # 7. Administrator Dashboard - Desktop (1440x900)
        # ----------------------------------------------------
        admin_ctx = browser.new_context(viewport={"width": 1440, "height": 900})
        a_page = admin_ctx.new_page()
        a_page.goto(f"{BASE_URL}/login.php", wait_until="networkidle")
        a_page.fill("#login-email", "admin@titiktemu.test")
        a_page.fill("#login-password", "admin123")
        a_page.locator("button[type='submit']").click()
        a_page.wait_for_load_state("networkidle")
        a_page.goto(f"{BASE_URL}/admin/index.php", wait_until="networkidle")
        time.sleep(0.5)
        a_page.screenshot(path=os.path.join(OUTPUT_DIR, "admin_overview_desktop.png"), full_page=False)
        a_page.screenshot(path=os.path.join(OUTPUT_DIR, "admin_dashboard_desktop.png"), full_page=False)
        print("Captured: admin_overview_desktop.png / admin_dashboard_desktop.png")

        # ----------------------------------------------------
        # 8. Administrator Dashboard - Mobile (390x844)
        # ----------------------------------------------------
        admin_m_ctx = browser.new_context(viewport={"width": 390, "height": 844}, is_mobile=True)
        am_page = admin_m_ctx.new_page()
        am_page.goto(f"{BASE_URL}/login.php", wait_until="networkidle")
        am_page.fill("#login-email", "admin@titiktemu.test")
        am_page.fill("#login-password", "admin123")
        am_page.locator("button[type='submit']").click()
        am_page.wait_for_load_state("networkidle")
        am_page.goto(f"{BASE_URL}/admin/index.php", wait_until="networkidle")
        time.sleep(0.5)
        am_page.screenshot(path=os.path.join(OUTPUT_DIR, "admin_overview_mobile.png"), full_page=False)
        am_page.screenshot(path=os.path.join(OUTPUT_DIR, "admin_dashboard_mobile.png"), full_page=False)
        print("Captured: admin_overview_mobile.png / admin_dashboard_mobile.png")

        # ----------------------------------------------------
        # 9. Claim Verification - Desktop (1440x900)
        # ----------------------------------------------------
        a_page.goto(f"{BASE_URL}/admin/claim-review.php?id=1", wait_until="networkidle")
        time.sleep(0.5)
        a_page.screenshot(path=os.path.join(OUTPUT_DIR, "claim_review_desktop.png"), full_page=False)
        a_page.screenshot(path=os.path.join(OUTPUT_DIR, "claim_verification_desktop.png"), full_page=False)
        print("Captured: claim_review_desktop.png / claim_verification_desktop.png")

        # ----------------------------------------------------
        # 10. Claim Verification - Mobile (390x844)
        # ----------------------------------------------------
        am_page.goto(f"{BASE_URL}/admin/claim-review.php?id=1", wait_until="networkidle")
        time.sleep(0.5)
        am_page.screenshot(path=os.path.join(OUTPUT_DIR, "claim_review_mobile.png"), full_page=False)
        am_page.screenshot(path=os.path.join(OUTPUT_DIR, "claim_verification_mobile.png"), full_page=False)
        print("Captured: claim_review_mobile.png / claim_verification_mobile.png")

        browser.close()
        print("All UI review screenshots captured successfully!")

if __name__ == "__main__":
    capture()
