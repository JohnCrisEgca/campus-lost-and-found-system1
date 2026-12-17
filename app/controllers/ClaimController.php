<?php
declare(strict_types=1);

/** CONTROLLER: claim requests from students and the staff decision. */
final class ClaimController
{
    public function __construct(private ItemModel $items, private ClaimModel $claims)
    {
    }

    /** Show the claim form. */
    public function create(): void
    {
        render('claims/create', ['item' => $this->openItem(), 'errors' => [], 'old' => []]);
    }

    /** Save the claim request. */
    public function store(): void
    {
        $item = $this->openItem();
        $claim = [
            'claimant_name' => trim(postString('claimant_name')),
            'contact_info' => trim(postString('contact_info')),
            'verification_notes' => trim(postString('verification_notes')),
        ];
        $file = $_FILES['proof_image'] ?? null;
        $errors = $this->validate($claim);
        if ($photoError = proofUploadError($file)) {
            $errors[] = $photoError;
        }
        if ($errors) {
            render('claims/create', ['item' => $item, 'errors' => $errors, 'old' => $claim]);
            return;
        }

        try {
            $claim['proof_image'] = saveProofImage($file);
        } catch (RuntimeException $exception) {
            error_log('Proof photo error: ' . $exception->getMessage());
            $errors[] = 'The photo could not be saved. Please try again.';
            render('claims/create', ['item' => $item, 'errors' => $errors, 'old' => $claim]);
            return;
        }

        try {
            $saved = $this->claims->create((int) $item['id'], $claim);
        } catch (Throwable $exception) {
            deleteProofImage($claim['proof_image']); // do not keep a photo without a claim
            throw $exception;
        }

        if ($saved) {
            flash('Your request was sent to campus staff for review.');
        } else {
            deleteProofImage($claim['proof_image']);
            flash('This item has already been claimed.', 'error');
        }
        redirect('index.php');
    }

    /** Show one proof photo. Only signed-in staff can open it. */
    public function proof(): void
    {
        requireStaff();
        $id = toId(queryString('id'));
        $claim = $id ? $this->claims->find($id) : null;
        $path = proofPath($claim['proof_image'] ?? null);
        if ($path === null) {
            showNotFound();
            return;
        }
        header('Content-Type: ' . PROOF_MIME[pathinfo($path, PATHINFO_EXTENSION)]);
        header('Content-Length: ' . filesize($path));
        header('Cache-Control: private, no-store');
        readfile($path);
    }

    /** Staff approves or declines a claim. */
    public function review(): void
    {
        requireStaff();
        $id = toId(postString('claim_id'));
        $decision = postString('decision');

        if ($id && $decision === 'Approved' && $this->claims->approve($id)) {
            flash('Claim approved. The item is now marked as claimed.');
        } elseif ($id && $decision === 'Rejected' && $this->claims->reject($id)) {
            flash('Claim declined.');
        } else {
            flash('That claim was already reviewed or is not valid.', 'error');
        }
        redirect('index.php?action=staff');
    }

    /** The item in the URL, only if it can still be claimed. */
    private function openItem(): array
    {
        $id = toId(queryString('id'));
        $item = $id ? $this->items->findPublic($id) : null;
        if (!$item || $item['status'] !== 'Open') {
            flash('That item is no longer available to claim.', 'error');
            redirect('index.php');
        }
        return $item;
    }

    private function validate(array $claim): array
    {
        $errors = [];
        if ($claim['claimant_name'] === '' || mb_strlen($claim['claimant_name']) > 120) {
            $errors[] = 'Enter your name (up to 120 characters).';
        }
        if ($claim['contact_info'] === '' || mb_strlen($claim['contact_info']) > 100) {
            $errors[] = 'Enter an email or phone number (up to 100 characters).';
        }
        if (mb_strlen($claim['verification_notes']) > 1500) {
            $errors[] = 'Keep the details under 1,500 characters.';
        }
        return $errors;
    }
}
