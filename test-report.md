# Test Report – AirAsia Rewards (HW3 and HW4)


| Test ID | Test | Status |
| --- | --- | --- |
| T01 | Validation test harness | Pass |
| T02 | View Gift Card List | Pass |
| T03 | View Gift Card Details | Pass |
| T04 | Add Gift Card | Pass |
| T05 | Update Gift Card | Pass |
| T06 | Delete Gift Card | Pass |
| T07 | Invalid or altered input handling | Pass |
| T08 | Invalid Gift Card identifier handling | Pass |
| T09 | Admin login | Pass |
| T10 | Customer login | Pass |
| T11 | Invalid login | Pass |
| T12 | Unauthenticated page access | Pass |
| T13 | Customer attempts Admin page access | Pass |
| T14 | Add Customer | Pass |
| T15 | Successful redemption | Pass |
| T16 | Insufficient point redemption | Pass |
| T17 | Customer profile shows only own account | Pass |

---

## T01 – Validation test harness

**Steps and input**
1. Open `/tests/validation-tests.php`.
2. Review the PASS/FAIL column. The required inputs are:
   - Valid data: `Starbucks e-Gift Card` / `Food & Beverage` / `50.00` / `5000`
   - Blank Card Name: `""`
   - Altered Card Type: `Cryptocurrency`
   - Zero Card Value: `0`
   - Negative Card Value: `-25`
   - Invalid Points Required: `12.5`
   - Additional checks: a name of only spaces, 101- and 100-character names, `retail` in the wrong letter case, the value `fifty`, 0 and -100 points, an empty submission, a field sent as an array, and 10 Card ID inputs.
3. Compare the GIFTCARD row count before and after loading the page.

**Expected result:** Valid data passes and each invalid case fails validation. Every row shows PASS. The page does not change the database.

**Actual result:** The page showed "25 of 25 tests passed" and every row read PASS. The harness only includes `validation.php` and never opens a database connection. The GIFTCARD count stayed at 20.

**Status:** Pass

---

## T02 – View Gift Card List

**Steps and input**
1. Open `/card-list.php`.
2. Check the cards shown, the links, and the navigation.

**Expected result:** All 20 seeded gift cards appear, each with the card image, Card Name, and Points Required. The image and the name both link to `card-details.php?card_id=<id>`. An "Add Gift Card" link is shown, and the shared header, navigation (Gift Card List, Add Gift Card), and footer appear.

**Actual result:** HTTP 200. 20 cards were shown in alphabetical order, each with an image, name, and formatted points (for example "18,000 points"). The image and name linked to the matching `card-details.php?card_id=…` (for example `card_id=15` for AirAsia Flight Voucher). The "Add Gift Card" button and the shared navigation were present.

**Status:** Pass

---

## T03 – View Gift Card Details

**Steps and input**
1. On card-list.php, click **Starbucks e-Gift Card**, which opens `card-details.php?card_id=1`.

**Expected result:** A read-only page shows the card image, Card ID, Card Name, Card Type, Card Value, and Points Required, matching the database. It has links to Update Gift Card, Delete Gift Card, and Return to Gift Card List.

**Actual result:** HTTP 200. The page showed Card ID 1, Starbucks e-Gift Card, Food & Beverage, $50.00, and 5,000, which matches seed.sql. The links went to `card-update.php?card_id=1`, `card-delete.php?card_id=1`, and `card-list.php`. The page has no form fields.

**Status:** Pass

---

## T04 – Add Gift Card

**Steps and input**
1. Click **Add Gift Card** in the navigation.
2. Enter Card Name `Test <b>Card</b>`, Card Type `Retail`, Card Value `12.50`, Points Required `1250`. The name contains HTML to check that output is escaped.
3. Click **Add Gift Card**.

**Expected result:** The form submits by POST, passes validation, and the record is inserted. The browser goes to card-list.php with a success message, and the new card appears with its name shown as text, not as HTML.

**Actual result:** POST returned **302** to `card-list.php?status=added`. The list showed "The Gift Card was added." and 21 cards. The new card (card_id 21) showed the name literally as `Test <b>Card</b>`, and the page source contained `Test &lt;b&gt;Card&lt;/b&gt;`. This confirms `htmlspecialchars()` escaped it. There is no Card ID input on the form.

**Status:** Pass

---

## T05 – Update Gift Card

**Steps and input**
1. Open the new card's details page and click **Update Gift Card**, which opens `card-update.php?card_id=21`.
2. Confirm the form is prepopulated.
3. Change the values to Card Name `Test Card Updated`, Card Type `Travel`, Card Value `99.99`, Points Required `9999`, and click **Save Changes**.
4. Repeat with invalid values: Card Value `0`, Points Required `abc`.

**Expected result:** The form shows the saved values with `Retail` selected. A valid submission updates the record by POST and redirects to `card-details.php?card_id=21`, which shows the new values. An invalid submission shows error messages and does not change the record.

**Actual result:** The form was prepopulated with `Test <b>Card</b>` (escaped), `Retail` selected, `12.50`, and `1250`, plus a hidden `card_id` of 21. The valid POST returned **302** to `card-details.php?card_id=21&status=updated`. That page showed "The Gift Card was updated" and the values Test Card Updated, Travel, $99.99, and 9,999. The invalid POST returned 200 with "Card Value must be greater than 0." and "Points Required must be a whole number…". The record was not changed.

**Status:** Pass

---

## T06 – Delete Gift Card

**Steps and input**
1. On the card 21 details page, click **Delete Gift Card**, which opens `card-delete.php?card_id=21` by GET.
2. Without confirming, reload `card-details.php?card_id=21`.
3. Send a POST to card-delete.php with `card_id=21` but without the confirmation field.
4. Click **Yes, Delete Gift Card**.

**Expected result:** The GET request shows the card's details and a confirmation form, and nothing is deleted. A POST without confirmation deletes nothing. The confirmed POST deletes the card and returns to card-list.php.

**Actual result:** The GET request returned 200 and showed Card ID 21, Test Card Updated, Travel, $99.99, 9,999, a warning, and the button. The card still existed after the GET (details returned 200) and after the unconfirmed POST (still 200). The confirmed POST returned **302** to `card-list.php?status=deleted`. The list showed "The Gift Card was deleted." and 20 cards. `card-details.php?card_id=21` then returned 404.

**Status:** Pass

---

## T07 – Invalid or altered input handling

**Steps and input**
1. On card-add.php, submit Card Name blank, Card Type `Crypto` (sent with curl because it is not a dropdown option), Card Value `-5`, and Points Required `12.5`.
2. Submit `card_name[]=x`, which sends the field as an array instead of a string.
3. In the browser, try the same values with the HTML `required`/`min` limits. The form uses `novalidate`, so the server checks are what get tested.

**Expected result:** No record is inserted. The page shows an error summary and an error message under each invalid field, and keeps the entered values. No PHP warnings or errors appear.

**Actual result:** Both submissions returned 200 and no record was inserted. Step 1 listed four errors: "Card Name is required.", "Card Type must be one of: Food & Beverage, Retail, Entertainment, Travel, Grocery.", "Card Value must be a positive number with up to 2 decimal places", and "Points Required must be a whole number…". The entered value `-5` was kept in the field. Step 2 was treated as a blank name ("Card Name is required.") with no PHP error.

**Status:** Pass

---

## T08 – Invalid Gift Card identifier handling

**Steps and input**
Request `card-details.php` with each of these `card_id` values: `999` (does not exist), `0`, `-1`, `abc`, `1.5`, `1 OR 1=1`, `<script>`, an empty value, no parameter at all, and `card_id[]=1`. Also try:
- `card-update.php?card_id=999`
- `card-delete.php?card_id=999`
- a POST to card-update.php with a hidden `card_id=abc`
- a POST to card-delete.php with `card_id=999&confirm=yes`

**Expected result:** No query runs for an invalid ID, and the page returns **400**. A valid ID with no matching card returns **404**. Both show a friendly "Gift Card Not Found" page, with the shared templates, that links back to the list. No PHP errors appear and nothing is changed.

**Actual result:** `999` and the deleted ID `21` returned **404** with "No Gift Card exists with ID 999. It may have been deleted." All other invalid values, including the empty value, the missing parameter, and the array, returned **400** with "The Gift Card ID is missing or invalid." The update and delete pages returned 404 for ID 999. The update POST with a bad hidden ID returned 400, and the delete POST for 999 returned 404. No rows were changed.

**Status:** Pass

---

# HW4 Tests – Login, Authorization, Customers, and Redemption

**Setup:** Before testing, `database/rewards.db` held the seed data: 5 USER, 5 ACCOUNT, 20 GIFTCARD, and 3 REDEMPTION rows. Account 2 (pjones) had 48,000 points and account 3 (test) had 3,200 points. The app ran on PHP's built-in server. Each request was sent with `curl`, and the status code, redirect target, returned HTML, and database rows were checked. Afterwards the database was restored to the seed data.

---

## T09 – Admin login

**Steps and input**
1. Open `/login.php`.
2. Enter Username `bsmith` and Password `mysecret`, then click **Log in**.

**Expected result:** The login succeeds and the Admin is redirected to card-list.php. A session cookie is set, and the navigation shows the Admin links.

**Actual result:** The POST to authenticate.php returned **302** to `card-list.php`. It set `AIRASIA_SESSION` with `HttpOnly` and `SameSite=Lax`. card-list.php returned 200. The navigation showed "bsmith (Admin)" with the **Add Gift Card** and **Add Customer** links.

**Status:** Pass

---

## T10 – Customer login

**Steps and input**
1. Open `/login.php`.
2. Enter Username `pjones` and Password `acrobat`, then click **Log in**.

**Expected result:** The login succeeds and the Customer is redirected to card-list.php. The navigation shows only Customer links, with no Admin links.

**Actual result:** The POST returned **302** to `card-list.php`, and the page returned 200. The navigation showed exactly Gift Card List, Redeem Gift Card, My Profile, "pjones (Customer)", and Log out. There were no Add Gift Card or Add Customer links.

**Status:** Pass

---

## T11 – Invalid login

**Steps and input**
Submit the login form with each of these:
- `bsmith` / `wrongpass` (wrong password)
- `nosuchuser` / `mysecret` (unknown username)
- blank username and blank password
- `BSMITH` / `mysecret` (username in the wrong letter case)

**Expected result:** Each attempt fails and returns to login.php with the same general message. The message does not say whether the username or the password was wrong. No session is created.

**Actual result:** All four returned **302** to `login.php?error=1`, and none set a session cookie. The login page showed only "Invalid username or password. Please try again." for every case.

**Status:** Pass

---

## T12 – Unauthenticated page access

**Steps and input**
1. With no session cookie, request `card-list.php`, `card-details.php?card_id=1`, `card-add.php`, `cust-add.php`, `customer-profile.php`, and `redeem.php`.
2. With no session cookie, POST `card_id=17&account_id=2` to `process-redemption.php`.
3. Log in as pjones, click **Log out**, then request `customer-profile.php` again with the old cookie.

**Expected result:** Every request redirects to login.php and no page content is sent. After logout, the user is returned to login.php and cannot reopen a protected page.

**Actual result:** Every GET returned **302** to `login.php` with an empty body (0 bytes). The process-redemption.php POST also returned 302 to login.php. logout.php returned 302 to `login.php?logged_out=1`, which showed "You have been logged out." Requesting customer-profile.php with the old cookie returned 302 to login.php.

**Status:** Pass

---

## T13 – Customer attempts Admin page access

**Steps and input**
1. Log in as `pjones` (Customer).
2. Type these URLs directly: `card-add.php`, `card-update.php?card_id=1`, `card-delete.php?card_id=2`, and `cust-add.php`.
3. Send POST requests directly: create user `sneaky` through cust-add.php, and delete card 2 with `card_id=2&confirm=yes` to card-delete.php.

**Expected result:** Each request is denied on the server with an Access Denied page, and nothing in the database changes.

**Actual result:** All four pages returned **403** with the heading "Access Denied". Both POST requests also returned 403. The database had no user named `sneaky`, and gift card 2 still existed.

**Status:** Pass

---

## T14 – Add Customer

**Steps and input**
1. Log in as `bsmith` (Admin) and open **Add Customer**.
2. Enter Username `jdoe`, Password and Confirm Password `Travel2026!`, First Name `Jordan`, Last Name `Doe`, Account Type `Standard`, and Starting Points `2500`. Submit the form.
3. Check the USER and ACCOUNT rows in the database.
4. Log in as `jdoe` / `Travel2026!`.
5. Submit the form again with username `jdoe`.

**Expected result:** The customer is created with role Customer and a linked ACCOUNT row. The stored password is a hash, not the plain text password. The confirmation page shows the customer's details but not the password. The new customer can log in, and a duplicate username is rejected.

**Actual result:** The POST returned **302** to `cust-add.php?created=6`. That page showed "Customer Added" with User ID 6, jdoe, Jordan, Doe, Customer, Account ID 6, Standard, and 2,500. The password did not appear anywhere on the page.
- The USER row's password was `$2y$12$LDOkKVmXU2w6oBbry6Q9ue05W.OyxL/qQe1EG0H8JEJTdJP9OtwTO`, a bcrypt hash from `password_hash()`. No row in the database contained the plain text.
- ACCOUNT row 6 was linked to userId 6.
- Logging in as jdoe returned 302 to card-list.php.
- The duplicate submission returned 200 with "That username is already in use. Please choose a different username."

**Status:** Pass

---

## T15 – Successful redemption

**Steps and input**
1. Log in as `pjones`, whose account 2 has 48,000 points.
2. Open **Redeem Gift Card** and select **Starbucks e-Gift Card**, which costs 5,000 points. This opens `redeem.php?card_id=1`.
3. Click **Confirm Redemption**.
4. Check the ACCOUNT and REDEMPTION tables and the profile page.
5. Rollback check: add a temporary database trigger that makes every ACCOUNT update fail, then submit another redemption. Remove the trigger afterwards.

**Expected result:** The confirmation page shows the card's name, value, points required, and the balance after. Confirming inserts one REDEMPTION row and lowers the balance by exactly 5,000. The success page shows the redeemed card and the updated balance. If the deduction fails, the transaction is rolled back, so no REDEMPTION row is created and no points are deducted.

**Actual result:**
- The confirmation page showed Starbucks e-Gift Card, Food & Beverage, $50.00, 5,000 points required, 48,000 current points, and 43,000 after.
- Confirming returned **302** to `redemption-success.php?redeem_id=4`. That page showed Starbucks e-Gift Card, $50.00, 5,000 points redeemed, the date, Premium (ID 2), and an updated balance of 43,000 points.
- In the database, REDEMPTION went from 3 rows to 4. The new row was `4 | 2026-11-30 00:48:16 | accountId 2 | cardId 1 | 5000`. Account 2 went from 48,000 to 43,000.
- The profile page showed 43,000 available points.
- Rollback check: the forced failure returned 500 with "Something went wrong and the redemption was cancelled. No points were deducted." The balance stayed at 43,000 and REDEMPTION stayed at 4 rows.

**Status:** Pass

---

## T16 – Insufficient point redemption

**Steps and input**
1. Log in as `test` / `rewards123`, whose account 3 has 3,200 points.
2. Select **AirAsia Flight Voucher**, which costs 18,000 points. This opens `redeem.php?card_id=15`.
3. Bypass the page and POST `card_id=15&account_id=3` directly to `process-redemption.php`.

**Expected result:** A helpful error explains the shortfall. No REDEMPTION row is created and the points do not change, even when the confirmation page is bypassed.

**Actual result:** The confirmation page showed "You do not have enough points to redeem this Gift Card", and there was no Confirm button. The direct POST returned **409** with the heading "Not Enough Points" and the message "It requires 18,000 points and your account has 3,200 points. You need 14,800 more points. No points were deducted." Account 3 stayed at 3,200 and REDEMPTION stayed at 4 rows.

**Status:** Pass

---

## T17 – Customer profile shows only own account

**Steps and input**
1. Log in as `test` (Customer, account 3).
2. Open `customer-profile.php?user_id=2&account_id=2`. User 2 is pjones.
3. Open `redemption-success.php?redeem_id=4`, which is pjones's redemption from T15.

**Expected result:** The profile always shows the logged-in customer, whatever the URL parameters are. Another customer's redemption cannot be viewed.

**Actual result:** The profile showed username `test` and 3,200 points, not pjones's details. The page ignores URL parameters and uses the user ID from the session. The redemption-success request returned **404** "Redemption Not Found", because that page only finds redemptions on the logged-in user's accounts.

**Status:** Pass

---

## HW4 defects

No defects were found while running T09–T17.
