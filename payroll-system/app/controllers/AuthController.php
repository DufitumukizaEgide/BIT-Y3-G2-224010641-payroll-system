<?php
class AuthController extends Controller
{
    // A valid bcrypt hash used to keep response time similar for unknown users.
    private const DUMMY_HASH = '$2y$12$G7dNxZir37DbSbKcj/s/7eqFXsvrZ6ZyUlDGlkn3yccSXxPOKmhUK';

    public function login(): void
    {
        $errors = [];
        $old = [];
        if ($this->isPost()) {
            $login = trim((string)($_POST['login'] ?? ''));
            $pw = (string)($_POST['password'] ?? '');
            $old['login'] = $login;

            $wait = Auth::lockedFor();
            if ($wait > 0) {
                $errors['_form'] = 'Too many failed attempts. Try again in ' . (int)ceil($wait / 60) . ' minute(s).';
            } elseif ($login === '' || $pw === '') {
                $errors['_form'] = 'Enter your username (or email) and password.';
            } else {
                $u = User::findByLogin($login);
                $ok = password_verify($pw, $u['password_hash'] ?? self::DUMMY_HASH);
                if ($u && $ok) {
                    Auth::login($u);
                    flash('success', 'Welcome back, ' . $u['username'] . '.');
                    redirect('dashboard');
                }
                Auth::recordFailure();
                $errors['_form'] = 'Invalid username/email or password.';
            }
        }
        $this->render('auth/login', ['title' => 'Sign in', 'errors' => $errors, 'old' => $old]);
    }

    public function register(): void
    {
        $errors = [];
        $old = [];
        if ($this->isPost()) {
            $in = [];
            foreach (['username', 'email', 'password', 'password_confirm'] as $k) {
                $in[$k] = is_string($_POST[$k] ?? null) ? $_POST[$k] : '';
            }
            $in['username'] = trim($in['username']);
            $in['email'] = trim($in['email']);
            $old = ['username' => $in['username'], 'email' => $in['email']];

            $v = new Validator($in);
            $v->required('username', 'Username')
              ->regex('username', '/^[A-Za-z0-9_.-]{3,50}$/', 'Username must be 3-50 characters: letters, digits, dot, underscore or hyphen.');
            $v->required('email', 'Email')->maxLen('email', 'Email', 120)->email('email', 'Email');
            if ($in['password'] === '') {
                $v->add('password', 'Password is required.');
            } elseif (strlen($in['password']) < 8 || !preg_match('/[A-Za-z]/', $in['password']) || !preg_match('/\d/', $in['password'])) {
                $v->add('password', 'Password must be at least 8 characters and contain a letter and a digit.');
            } elseif (strlen($in['password']) > 72) {
                $v->add('password', 'Password must not exceed 72 characters.');
            }
            if ($in['password_confirm'] !== $in['password']) {
                $v->add('password_confirm', 'Passwords do not match.');
            }
            $errors = $v->errors();
            if (!isset($errors['username']) && User::usernameTaken($in['username'])) {
                $errors['username'] = 'That username is already taken.';
            }
            if (!isset($errors['email']) && User::emailTaken($in['email'])) {
                $errors['email'] = 'That email is already registered.';
            }

            if (!$errors) {
                try {
                    // Role is never taken from the form: self-registration is always 'employee'.
                    User::create($in['username'], $in['email'], password_hash($in['password'], PASSWORD_DEFAULT), 'employee');
                    flash('success', 'Account created. You can now sign in.');
                    redirect('auth/login');
                } catch (PDOException $ex) {
                    if ($ex->getCode() !== '23000') {
                        throw $ex;
                    }
                    $errors['_form'] = 'That username or email is already registered.';
                }
            }
        }
        $this->render('auth/register', ['title' => 'Register', 'errors' => $errors, 'old' => $old]);
    }

    public function logout(): void
    {
        Auth::logout();
        Session::start();
        flash('success', 'You have been signed out.');
        redirect('auth/login');
    }
}
