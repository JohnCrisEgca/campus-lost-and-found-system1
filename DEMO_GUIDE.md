# Gabay sa report (demo)

## Bago mag-report

- [ ] Naka-start ang Apache at MySQL sa XAMPP
- [ ] Na-import ang `lost_and_found.sql` at `sample_data.sql` (kung luma ang database mo, i-import din ang `add_proof_image.sql` nang isang beses)
- [ ] May dalawang JPG o PNG na larawan na handang i-upload sa demo
- [ ] May `config/local.php` na at nasubukan mo na ang staff login
- [ ] Na-practice nang buo kahit isang beses

Para ibalik sa umpisa ang data: sa phpMyAdmin, i-Drop ang `campus_lost_found`, tapos i-import ulit ang dalawang SQL file.

## Daloy ng demo (mga 5 minuto)

1. **Home page:** ipakita ang search, filter at page numbers.
2. **Create:** mag-report ng item.
3. **Read:** pindutin ang "View details".
4. **Claim:** mag-send ng claim request. Kailangan ng proof photo; ipakita rin na hindi tinatanggap ang maling file (halimbawa `.txt`).
5. **Staff login**, tingnan ang proof photo sa staff desk, tapos **Approve** ang claim.
6. **Update:** i-edit ang isang report.
7. **Delete:** burahin ang isang report.
8. **Responsive:** F12, tapos Ctrl+Shift+M para sa itsura sa phone.

## Hatian ng report (2 miyembro)

| Miyembro | Paksa | Files na ipapakita |
|----------|-------|--------------------|
| John Cris G. Egca | Introduction: problema at layunin, home page, MVC at routes, CRUD demo (hakbang 1 hanggang 3, 6 at 7) | `app/views/items/index.php`, `index.php`, `app/controllers/ItemController.php`, `app/models/ItemModel.php` |
| Ryan M. Balinas | Database at connection, claim at staff, security at testing (hakbang 4, 5 at 8) | `config/database.php`, `database/lost_and_found.sql`, `app/models/ClaimModel.php`, `TESTING.md` |

Magpalitan ayon sa numero ng hakbang sa daloy ng demo sa itaas. Dapat kayang ipaliwanag ng dalawa ang buong system, dahil puwedeng magtanong ang titser sa alinman sa inyo.

## Paano i-explain ang MVC

- **Model:** kumakausap sa database.
- **View:** ang nakikita ng user.
- **Controller:** tumatanggap ng request, nagche-check, tapos tinatawag ang Model at View.

Halimbawa, kapag pinindot ang **Post report**:

1. Pupunta ang form sa `index.php?action=report`.
2. Titingnan ng `index.php` ang listahan ng routes at tatawagin ang `ItemController::store()`.
3. Iche-check ng `validate()` kung tama ang mga input.
4. Ise-save ng `ItemModel::create()` sa database.
5. Babalik sa home page na may success message.

## Mga posibleng itanong

**Saan ang database connection?**
Sa `config/database.php`. PDO ang gamit namin.

**Ano ang dalawang table?**
`items` at `claims`. Naka-connect sila sa `item_id`. Kapag binura ang item, kasamang nabubura ang claims nito.

**Saan ginamit ang Bootstrap?**
Navbar, grid (`row` at `col`), cards, forms, buttons, tables, badges, alerts at pagination.

**Paano protektado sa SQL injection?**
Prepared statements: hiwalay ang input ng user sa SQL command.

**Paano protektado sa XSS?**
Dumadaan sa `e()` function ang text bago i-display.

**Ano ang CSRF token?**
Sikretong code sa bawat form para hindi makapag-submit ang ibang website gamit ang session mo.

**Paano naka-save ang password?**
Naka-hash (`password_hash`), at chine-check gamit ang `password_verify`.

**Bakit may transaction sa pag-approve?**
Tatlong pagbabago ang sabay: approve ang isang claim, decline ang iba, at gawing Claimed ang item. Kapag may pumalya, walang magbabago.
