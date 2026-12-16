<?php
declare(strict_types=1);

/** CONTROLLER: item reports (Create, Read, Update, Delete). */
final class ItemController
{
    private const PER_PAGE = 9;

    public function __construct(private ItemModel $items, private ClaimModel $claims)
    {
    }

    /** READ: home page with search, filters and page numbers. */
    public function index(): void
    {
        $filters = [
            'q' => trim(queryString('q')),
            'type' => queryString('type'),
            'category' => queryString('category'),
            'status' => queryString('status'),
        ];
        $total = $this->items->count($filters);
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page = min($pages, toId(queryString('page')) ?? 1);

        render('items/index', [
            'items' => $this->items->search($filters, self::PER_PAGE, ($page - 1) * self::PER_PAGE),
            'stats' => $this->items->stats(),
            'categories' => ItemModel::CATEGORIES,
            'filters' => $filters,
            'page' => $page,
            'pages' => $pages,
        ]);
    }

    /** READ: details of one item. */
    public function show(): void
    {
        $item = $this->findItem(queryString('id'));
        if (!$item) {
            showNotFound();
            return;
        }
        render('items/show', ['item' => $item]);
    }

    /** CREATE: show the empty form. */
    public function create(): void
    {
        $this->showForm(null, ['date_reported' => date('Y-m-d')]);
    }

    /** CREATE: save the new report. */
    public function store(): void
    {
        $data = $this->formData();
        $errors = $this->validate($data);
        if ($errors) {
            $this->showForm(null, $data, $errors);
            return;
        }

        $this->items->create($data);
        flash('Your report has been posted.');
        redirect('index.php');
    }

    /** UPDATE: show the form filled with the current values (staff only). */
    public function edit(): void
    {
        requireStaff();
        $item = $this->findItem(queryString('id'));
        if (!$item) {
            showNotFound();
            return;
        }
        $this->showForm((int) $item['id'], $item);
    }

    /** UPDATE: save the changes (staff only). */
    public function update(): void
    {
        requireStaff();
        $item = $this->findItem(postString('id'));
        if (!$item) {
            showNotFound();
            return;
        }

        $data = $this->formData();
        $errors = $this->validate($data);
        if ($errors) {
            $this->showForm((int) $item['id'], $data, $errors);
            return;
        }

        $this->items->update((int) $item['id'], $data);
        flash('The report has been updated.');
        redirect('index.php?action=staff');
    }

    /** DELETE: remove a report (staff only). */
    public function destroy(): void
    {
        requireStaff();
        $id = toId(postString('id'));
        $photos = $id ? $this->claims->proofFilesForItem($id) : [];
        if ($id && $this->items->delete($id)) {
            array_map('deleteProofImage', $photos); // the claims are deleted with the item
            flash('The report has been deleted.');
        } else {
            flash('That report could not be found.', 'error');
        }
        redirect('index.php?action=staff');
    }

    private function findItem(string $id): ?array
    {
        $id = toId($id);
        return $id ? $this->items->find($id) : null;
    }

    /** The same form is used for adding ($id = null) and editing. */
    private function showForm(?int $id, array $old, array $errors = []): void
    {
        render('items/form', [
            'id' => $id,
            'old' => $old,
            'errors' => $errors,
            'categories' => ItemModel::CATEGORIES,
        ]);
    }

    private function formData(): array
    {
        return [
            'item_name' => trim(postString('item_name')),
            'report_type' => postString('report_type'),
            'category' => postString('category'),
            'location_text' => trim(postString('location_text')),
            'date_reported' => postString('date_reported'),
            'description' => trim(postString('description')),
        ];
    }

    /** Server-side checking of the form. Returns a list of error messages. */
    private function validate(array $data): array
    {
        $errors = [];
        if ($data['item_name'] === '' || mb_strlen($data['item_name']) > 120) {
            $errors[] = 'Enter an item name (1 to 120 characters).';
        }
        if (!in_array($data['report_type'], ['Lost', 'Found'], true)) {
            $errors[] = 'Choose whether the item was lost or found.';
        }
        if (!in_array($data['category'], ItemModel::CATEGORIES, true)) {
            $errors[] = 'Choose a category.';
        }
        if ($data['location_text'] === '' || mb_strlen($data['location_text']) > 150) {
            $errors[] = 'Enter a campus location (1 to 150 characters).';
        }
        $date = DateTime::createFromFormat('!Y-m-d', $data['date_reported']);
        if (!$date || $date->format('Y-m-d') !== $data['date_reported'] || $date > new DateTime('today')) {
            $errors[] = 'Choose a valid date that is not in the future.';
        }
        if (mb_strlen($data['description']) > 3000) {
            $errors[] = 'Keep the description under 3,000 characters.';
        }
        return $errors;
    }
}
