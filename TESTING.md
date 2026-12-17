# Test cases

Run these on your own computer (XAMPP) and write **Pass** or **Fail** in the last column.

| # | Test | Steps | Expected result | Result |
|---|------|-------|-----------------|--------|
| 1 | Database connection | Start Apache and MySQL, open the home page | Home page loads with the summary numbers | |
| 2 | Database turned off | Stop MySQL, refresh the page | "Cannot connect to the database" message | |
| 3 | Create a report | Report an item, fill in all fields, post | Success message; item appears on the home page | |
| 4 | Required fields | Click "Post report" on an empty form | Form is not sent; the missing field is pointed out | |
| 5 | Future date | Type tomorrow's date and post | Date is not accepted | |
| 6 | Read details | Click "View details" on a card | All item information is shown | |
| 7 | Search and filter | Search a word, then filter by category | Only matching items are shown | |
| 8 | Page numbers | With more than 9 items, click page 2 | The next items are shown | |
| 9 | Claim an item | Click "Claim item", fill in the form, send | Success message; request appears in Staff desk | |
| 10 | Wrong password | Staff login with a wrong password | "Wrong password" message | |
| 11 | Staff only | While signed out, open `index.php?action=staff` | Sent to the staff login page | |
| 12 | Approve claim | Staff desk, click "Approve" | Item status becomes Claimed and it leaves both "All item reports" and the public board. The claim shows under "Recent decisions" | |
| 13 | Decline claim | Send a new claim, click "Decline" | Claim is declined; item stays Open | |
| 14 | Update a report | Staff desk, "Edit", change the name, save | New name is shown | |
| 15 | Delete a report | Staff desk, "Delete", confirm | Item is removed from the list | |
| 16 | Page not found | Open `index.php?action=view&id=99999` | "Page not found" message | |
| 17 | Phone screen | In Chrome press F12, then Ctrl+Shift+M | Layout fits the screen and the menu button works | |
| 18 | Proof photo is required | Open "Claim item", fill in the text fields, leave the photo empty, send | The browser asks for a photo; the request is not sent | |
| 19 | Claim with a photo | Choose a JPG or PNG photo, send | Success message; the photo appears in Staff desk next to the request | |
| 20 | Wrong file type | Choose a `.txt` file, or a text file renamed to `.jpg`, send | "The proof must be a JPG, PNG or WebP photo."; nothing is saved | |
| 21 | Photo too large | Choose a photo bigger than 5 MB, send | "The photo is too large. Choose one up to 5 MB."; nothing is saved | |
| 22 | Photo is staff only | Sign out, open a photo link such as `index.php?action=proof&id=1` | Sent to the staff login page; the photo is not shown | |
| 23 | Photo removed with the report | Delete a report that has a claim with a photo | The report and its claims are removed | |
| 24 | Item photo | Create a report with a valid JPG, PNG or WebP item photo | The report card and details show the uploaded item photo | |
| 25 | Invalid item photo | Upload a text file renamed with a `.jpg` extension | The form rejects it and does not create an item or save a photo | |
| 26 | Reporter contact privacy | Create a report, view its public card and details, then open the staff desk | Contact is visible to signed-in staff only, not public pages | |
| 27 | Staff statistics | Open Staff desk with pending claims and current-month found reports | Pending count, this month's found count, and most common category are accurate | |
