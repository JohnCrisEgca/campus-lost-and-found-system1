<?php
declare(strict_types=1);

final class ItemController
{
    private const PER_PAGE = 9;

    public function __construct(private ItemModel $items)
    {
    }

    public function handle(string $action): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $this->handlePost($action);
            return;
        }

        switch ($action) {
            case 'create':
                render('items/create', ['errors' => [], 'old' => []]);
                return;
            case 'edit':
                $this->edit();
                return;
            case 'view':
                $this->view();
                return;
            case 'claim':
                $this->claim();
                return;
            case 'staff-login':
                render('staff/login', ['errors' => []]);
                return;
            case 'staff':
                $this->staff();
                return;
            case 'home':
            default:
                $this->home();
        }
    }

    private function home(): void
    {
        $filters = [
            'q' => trim($this->queryString('q')),
            'type' => $this->queryString('type'),
            'category' => $this->queryString('category'),
            'status' => $this->queryString('status'),
        ];
        $total = $this->items->countSearch($filters);
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page = min($pages, max(1, (int) $this->queryString('page')));

        render('items/index', [
            'items' => $this->items->search($filters, self::PER_PAGE, ($page - 1) * self::PER_PAGE),
            'stats' => $this->items->stats(),
            'categories' => ItemModel::categories(),
            'filters' => $filters,
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ]);
    }

    private function claim(): void
    {
        render('items/claim', ['item' => $this->claimableItem(), 'errors' => [], 'old' => []]);
    }

    private function claimableItem(): array
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $item = $id ? $this->items->find($id) : null;
        if (!$item || $item['status'] !== 'Open') {
            flash('That item is no longer available to claim.', 'error');
            redirect('index.php');
        }
        return $item;
    }

    private function handlePost(string $action): void
    {
        switch ($action) {
            case 'report':
                $this->create();
                return;
            case 'update-item':
                $this->update();
                return;
            case 'delete-item':
                $this->delete();
                return;
            case 'claim':
                $this->submitClaim();
                return;
            case 'staff-login':
                $this->login();
                return;
            case 'staff-review':
                $this->review();
                return;
            case 'staff-logout':
                unset($_SESSION['staff_authenticated']);
                session_regenerate_id(true);
                flash('You have signed out.');
                redirect('index.php');
            default:
                http_response_code(404);
                exit('Page not found.');
        }
    }

    private function create(): void
    {
        $old = $this->itemInput();
        $errors = $this->validateItem($old);
        if (!$errors) {
            try {
                $this->items->create($old);
                flash('Your report is live. Thanks for helping the campus community.');
                redirect('index.php');
            } catch (PDOException $exception) {
                error_log('Campus item report failed: ' . $exception->getMessage());
                $errors[] = 'We could not save your report. Please try again.';
            }
        }
        render('items/create', ['errors' => $errors, 'old' => $old]);
    }

    private function update(): void
    {
        $this->requireStaff();
        $id = $this->postId();
        $item = $id ? $this->items->find($id) : null;
        if (!$item) {
            flash('That report could not be found.', 'error');
            redirect('index.php?action=staff');
        }

        $old = $this->itemInput();
        $errors = $this->validateItem($old);
        if (!$errors) {
            try {
                $this->items->update($id, $old);
                flash('The item report has been updated.');
                redirect('index.php?action=staff');
            } catch (PDOException $exception) {
                error_log('Campus item update failed: ' . $exception->getMessage());
                $errors[] = 'We could not update this report. Please try again.';
            }
        }
        render('items/create', ['item' => $item, 'errors' => $errors, 'old' => $old]);
    }

    private function delete(): void
    {
        $this->requireStaff();
        $id = $this->postId();
        if (!$id || !$this->items->delete($id)) {
            flash('That report could not be found.', 'error');
        } else {
            flash('The item report and its claim requests have been deleted.');
        }
        redirect('index.php?action=staff');
    }

    private function submitClaim(): void
    {
        $item = $this->claimableItem();
        $claim = [
            'claimant_name' => trim($this->postString('claimant_name')),
            'contact_info' => trim($this->postString('contact_info')),
            'verification_notes' => trim($this->postString('verification_notes')),
        ];
        $errors = [];
        if ($claim['claimant_name'] === '' || mb_strlen($claim['claimant_name']) > 120) {
            $errors[] = 'Enter your name (up to 120 characters).';
        }
        if ($claim['contact_info'] === '' || mb_strlen($claim['contact_info']) > 100) {
            $errors[] = 'Enter an email or phone number (up to 100 characters).';
        }
        if (mb_strlen($claim['verification_notes']) > 1500) {
            $errors[] = 'Keep your item details under 1,500 characters.';
        }
        if (!$errors) {
            try {
                if ($this->items->requestClaim((int) $item['id'], $claim)) {
                    flash('Your claim was sent to campus staff for review.');
                } else {
                    flash('This item has already been claimed.', 'error');
                }
                redirect('index.php');
            } catch (PDOException $exception) {
                error_log('Campus item claim failed: ' . $exception->getMessage());
                $errors[] = 'We could not submit your claim. Please try again.';
            }
        }
        render('items/claim', ['item' => $item, 'errors' => $errors, 'old' => $claim]);
    }

    private function login(): void
    {
        $hash = getenv('STAFF_PASSWORD_HASH') ?: '';
        $password = $this->postString('password');
        if ($hash !== '' && password_verify($password, $hash)) {
            session_regenerate_id(true);
            $_SESSION['staff_authenticated'] = true;
            flash('You are signed in to the staff desk.');
            redirect('index.php?action=staff');
        }

        $errors = [$hash === ''
            ? 'Staff sign-in is not configured. Set STAFF_PASSWORD_HASH on the server.'
            : 'That password did not match. Please try again.'];
        render('staff/login', ['errors' => $errors]);
    }

    private function review(): void
    {
        $this->requireStaff();
        $id = $this->postId('claim_id');
        $decision = $this->postString('decision');
        if (!$id || !in_array($decision, ['Approved', 'Rejected'], true)) {
            flash('That review request was not valid.', 'error');
        } else {
            try {
                $reviewed = $this->items->reviewClaim($id, $decision);
                flash($reviewed
                    ? ($decision === 'Approved' ? 'Claim approved and item marked as claimed.' : 'Claim declined.')
                    : 'This request has already been reviewed or the item is no longer open.',
                    $reviewed ? 'success' : 'error');
            } catch (PDOException $exception) {
                error_log('Campus claim review failed: ' . $exception->getMessage());
                flash('We could not update that claim. Please try again.', 'error');
            }
        }
        redirect('index.php?action=staff');
    }

    private function edit(): void
    {
        $this->requireStaff();
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $item = $id ? $this->items->find($id) : null;
        if (!$item) {
            flash('That report could not be found.', 'error');
            redirect('index.php?action=staff');
        }
        render('items/create', ['item' => $item, 'errors' => [], 'old' => $item]);
    }

    private function view(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $item = $id ? $this->items->find($id) : null;
        if (!$item) {
            http_response_code(404);
            render('items/not-found');
            return;
        }
        render('items/show', ['item' => $item]);
    }

    private function staff(): void
    {
        if (empty($_SESSION['staff_authenticated'])) {
            redirect('index.php?action=staff-login');
        }
        render('staff/index', [
            'claims' => $this->items->pendingClaims(),
            'items' => $this->items->allItems(),
            'history' => $this->items->reviewedClaims(),
        ]);
    }

    private function itemInput(): array
    {
        return [
            'item_name' => trim($this->postString('item_name')),
            'report_type' => $this->postString('report_type'),
            'category' => $this->postString('category'),
            'location_text' => trim($this->postString('location_text')),
            'date_reported' => $this->postString('date_reported'),
            'description' => trim($this->postString('description')),
        ];
    }

    private function postString(string $key): string
    {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? $value : '';
    }

    private function queryString(string $key): string
    {
        $value = $_GET[$key] ?? '';
        return is_string($value) ? $value : '';
    }

    private function validateItem(array $item): array
    {
        $errors = [];
        if ($item['item_name'] === '' || mb_strlen($item['item_name']) > 120) {
            $errors[] = 'Enter an item name of 1–120 characters.';
        }
        if (!in_array($item['report_type'], ['Lost', 'Found'], true)) {
            $errors[] = 'Choose whether the item was lost or found.';
        }
        if (!in_array($item['category'], ItemModel::categories(), true)) {
            $errors[] = 'Choose a category.';
        }
        if ($item['location_text'] === '' || mb_strlen($item['location_text']) > 150) {
            $errors[] = 'Enter a campus location of 1–150 characters.';
        }
        $date = DateTime::createFromFormat('!Y-m-d', $item['date_reported']);
        if (!$date || $date->format('Y-m-d') !== $item['date_reported'] || $date > new DateTime('today')) {
            $errors[] = 'Choose a valid date that is not in the future.';
        }
        if (mb_strlen($item['description']) > 3000) {
            $errors[] = 'Keep the description under 3,000 characters.';
        }
        return $errors;
    }

    private function postId(string $key = 'id'): ?int
    {
        $raw = $_POST[$key] ?? null;
        if (!is_string($raw) && !is_int($raw)) {
            return null;
        }
        $id = filter_var($raw, FILTER_VALIDATE_INT);
        return $id !== false && $id !== null && $id > 0 ? $id : null;
    }

    private function requireStaff(): void
    {
        if (empty($_SESSION['staff_authenticated'])) {
            http_response_code(403);
            exit('Staff access required.');
        }
    }
}
