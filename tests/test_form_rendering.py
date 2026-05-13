from playwright.sync_api import sync_playwright
import sys

def test_form_rendering():
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)
        page = browser.new_page()

        try:
            # Go to the local PHP server
            page.goto("http://localhost:8000/index.php")

            # Check Title
            assert page.title() == "Form Booking Antrean Meja Makan"

            # Check Heading
            heading = page.query_selector("h1")
            assert heading.inner_text() == "FORM BOOKING ANTRIAN MEJA MAKAN"

            # Check Form
            form = page.query_selector("form")
            assert form.get_attribute("method") == "post"
            assert form.get_attribute("action") == "proses_input.php"

            # Check Username Input
            username = page.query_selector('input[name="username"]')
            assert username.get_attribute("type") == "text"
            assert username.get_attribute("id") == "username"
            assert username.get_attribute("maxlength") == "20"
            assert username.get_attribute("required") == ""

            # Check Password Input
            password = page.query_selector('input[name="password"]')
            assert password.get_attribute("type") == "password"
            assert password.get_attribute("id") == "password"
            assert password.get_attribute("maxlength") == "20"
            assert password.get_attribute("required") == ""

            # Check No Meja Input
            no_meja = page.query_selector('input[name="noMeja"]')
            assert no_meja.get_attribute("type") == "number"
            assert no_meja.get_attribute("id") == "noMeja"
            assert no_meja.get_attribute("required") == ""

            # Check Jenis Kelamin Select
            jenis_kelamin = page.query_selector('select[name="jenisKelamin"]')
            assert jenis_kelamin is not None
            options = jenis_kelamin.query_selector_all("option")
            assert len(options) == 2
            assert options[0].get_attribute("value") == "Pria"
            assert options[0].inner_text() == "Pria"
            assert options[1].get_attribute("value") == "Wanita"
            assert options[1].inner_text() == "Wanita"

            # Check Tanggal Booking Input
            tanggal_booking = page.query_selector('input[name="tanggalBooking"]')
            assert tanggal_booking.get_attribute("type") == "date"
            assert tanggal_booking.get_attribute("id") == "tanggalBooking"
            assert tanggal_booking.get_attribute("required") == ""

            # Check Submit Button
            submit_btn = page.query_selector('button[type="submit"]')
            assert submit_btn is not None
            assert submit_btn.get_attribute("id") == "btn-kirim"
            assert submit_btn.inner_text() == "Booking Antrean"

            print("All Playwright rendering tests passed!")

        except Exception as e:
            print(f"Test failed: {e}")
            sys.exit(1)
        finally:
            browser.close()

if __name__ == "__main__":
    test_form_rendering()
