<?php
declare(strict_types=1);

/** CONTROLLER: staff sign in, sign out and dashboard. */
final class StaffController
{
    public function __construct(private ItemModel $items, private ClaimModel $claims)
    {
    }

    public function loginForm(): void
    {
        render('staff/login', ['error' => '']);
    }

    public function login(): void
    {
        // Only the hashed password is stored, never the real password.
        $hash = getenv('STAFF_PASSWORD_HASH') ?: '';

        if ($hash !== '' && password_verify(postString('password'), $hash)) {
            session_regenerate_id(true);
            $_SESSION['staff_authenticated'] = true;
            flash('You are signed in as staff.');
            redirect('index.php?action=staff');
        }

        render('staff/login', [
            'error' => $hash === ''
                ? 'Staff sign-in is not set up yet. Add STAFF_PASSWORD_HASH to config/local.php.'
                : 'Wrong password. Please try again.',
        ]);
    }

    public function logout(): void
    {
        unset($_SESSION['staff_authenticated']);
        session_regenerate_id(true);
        flash('You have signed out.');
        redirect('index.php');
    }

    public function dashboard(): void
    {
        requireStaff();
        render('staff/dashboard', [
            'claims' => $this->claims->pending(),
            'history' => $this->claims->history(),
            'items' => $this->items->unclaimed(),
            'stats' => $this->items->staffStats() + [
                'pending_claims' => $this->claims->pendingCount(),
            ],
        ]);
    }
}
