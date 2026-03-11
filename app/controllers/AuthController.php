<?php
/**
 * AuthController - AutoWash CI
 */
class AuthController extends Controller
{

    private $userModel;

    public function __construct()
    {
        parent::__construct();
    }

    public function index(): void
    {
        if (Auth::isLoggedIn()) {
            Auth::redirectByRole();
        }
        $this->view('auth/login', ['flash' => $this->getFlash()], 'public');
    }

    public function login(): void
    {
        if (!$this->isPost()) {
            $this->redirect('login');
        }

        $email = $this->post('email');
        $password = $this->post('password');

        if (empty($email) || empty($password)) {
            $this->flash('error', 'Email et mot de passe requis.');
            $this->redirect('login');
            return;
        }

        $user = $this->db->queryOne("SELECT * FROM users WHERE email = ? AND actif = 1", [$email]);

        if (!$user || !Auth::verifyPassword($password, $user['password'])) {
            $this->flash('error', 'Identifiants incorrects. Veuillez réessayer.');
            $this->redirect('login');
            return;
        }

        Auth::login($user);

        // Si le rôle est client, on récupère aussi le profil client
        if ($user['role'] === 'client') {
            $client = $this->db->queryOne("SELECT * FROM clients WHERE user_id = ?", [$user['id']]);
            if ($client) {
                $_SESSION['client_id'] = $client['id'];
            }
        }

        $this->flash('success', 'Bienvenue, ' . $user['nom'] . ' !');
        Auth::redirectByRole();
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('login');
    }
}

