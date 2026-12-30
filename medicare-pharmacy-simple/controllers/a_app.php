<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/bootstrap.php';
require_once __DIR__ . '/../models/a_model.php';
require_once __DIR__ . '/a_delivery_controller.php';
require_once __DIR__ . '/a_auth_controller.php';
require_once __DIR__ . '/a_staff_controller.php';
require_once __DIR__ . '/a_prescription_controller.php';
require_once __DIR__ . '/a_settings_controller.php';
require_once __DIR__ . '/../models/session.php';
require_once __DIR__ . '/../models/cookies.php';
require_once __DIR__ . '/../models/a_delivery.php';

final class PharmacyController
{
    use AdminDeliveryActions;
    use AdminAuthActions;
    use AdminStaffActions;
    use AdminPrescriptionActions;
    use AdminSettingsActions;
    private const AUTH_PAGES = ['login', 'register', 'forgot'];
    private const PAGES = ['overview', 'staff', 'prescriptions', 'customers', 'delivery', 'riders', 'security'];
    private const ROLES = ['Salesperson', 'Pharmacist'];
    private const STATUSES = ['Pending', 'Approved', 'Rejected'];
    private array|false $user = false;

    public function __construct(private Account $accounts, private Pharmacy $pharmacy, private AdminDelivery $delivery, private RememberCookies $cookies)
    {
    }

     
    public function run(string $method, array $query, array $post, array $files): void
    {
        if (isset($_SESSION['user_id'])) {
            $this->user = $this->accounts->find((int) $_SESSION['user_id']);
            if (!UserSession::valid($this->user)) {
                UserSession::clear();
                $_SESSION['token'] = bin2hex(random_bytes(32));
                $this->cookies->forget();
                $this->user = false;
            }
        }

        if (!$this->user && !isset($_SESSION['user_id'])) {
            $restored = $this->cookies->restore($this->accounts);
            if ($restored) {
                UserSession::signIn($restored);
                $this->user = $restored;
            }
        }
        if ($this->user && $this->user['role'] === 'salesperson') {
            header('Location: salesperson/', true, 303);
            exit;
        }
        if ($this->user && $this->user['role'] === 'delivery') {
            header('Location: d_rider.php', true, 303);
            exit;
        }
        $page = Form::text($query, 'page');
        $pages = $this->user ? self::PAGES : self::AUTH_PAGES;
        $page = in_array($page, $pages, true) ? $page : $pages[0];
        

        if ($method === 'GET') {
            if ($this->user && isset($query['attachment'])) {
                $this->download($this->id($query, 'attachment'));
                return;
            }
            $this->render($page, $query);
            return;
        }

        if ($method !== 'POST') {
            header('Allow: GET, POST');
            http_response_code(405);
            return;
        }

        $action = Form::text($post, 'action');
        $ajaxLogin = $action === 'login' && ($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json';
        if (!hash_equals((string) ($_SESSION['token'] ?? ''), Form::text($post, 'token'))) {
            if ($ajaxLogin) {
                $this->json(['errors' => ['form' => 'This form expired. Refresh the page and try again.']], 403);
                return;
            }
            http_response_code(403);
            $message = 'This form expired. Return to MediCare and try again.';
            $errorMessage = $message;
            require __DIR__ . '/../views/a_view.php';
            return;
        }

        $form = new Form($post);
        if (!$this->user && in_array($action, self::AUTH_PAGES, true)) {
            $this->submitAuth($action, $form, $post, $ajaxLogin);
            if ($ajaxLogin) {
                $this->json($form->errors ? ['errors' => $form->errors] : ['redirect' => $this->user && $this->user['role'] === 'delivery' ? 'd_rider.php' : ($this->user && $this->user['role'] === 'salesperson' ? 'salesperson/' : 'a_app.php?page=overview')], $form->errors ? 422 : 200);
                return;
            }
            $page = $action;
        } elseif ($this->user) {
            if ($ajaxLogin) {
                $this->json(['redirect' => 'a_app.php?page=overview']);
                return;
            }
            $page = $this->submitWorkspace($action, $form, $post, $files, $query);
        } else {
            $this->redirect('login');
        }
        http_response_code(422);
        $this->render($page, $query, $form);
    }

     
    private function submitWorkspace(string $action, Form $form, array $post, array $files, array &$query): string
    {
        switch ($action) {
            case 'logout':
                $this->cookies->forget();
                UserSession::clear();
                $_SESSION['token'] = bin2hex(random_bytes(32));
                $this->redirect('login');

            case 'rider-create':
                $name = $form->name();
                $email = $form->email();
                $username = $form->username();
                $password = $form->password('password', true);
                if (!$form->errors) {
                    try {
                        $this->accounts->create($name, $email, $username, $password, 'delivery');
                        $this->redirect('riders', 'Delivery person account created.');
                    } catch (PDOException $error) {
                        if ((string) $error->getCode() !== '23000') {
                            throw $error;
                        }
                        $form->errors['username'] = 'Username or email already exists.';
                    }
                }
                return 'riders';

            case 'staff-save':
            case 'staff-delete':
                $this->submitStaff($action, $form, $post, $query);
                return 'staff';

            case 'review':
            case 'upload':
                $this->submitPrescription($action, $form, $post, $files, $query);
                return 'prescriptions';

            case 'delivery-save':
            case 'delivery-delete':
            case 'delivery-confirm':
                $this->submitDelivery($action, $form, $post, $query);
                return 'delivery';

            case 'profile':
            case 'password':
                $query['tab'] = $action;
                $this->submitSettings($action, $form);
                return 'security';

            default:
                $this->redirect('overview');
        }
    }

     
    private function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_THROW_ON_ERROR);
    }

    private function redirect(string $page, string $message = '', array $query = []): never
    {
        if ($message !== '') {
            $_SESSION['message'] = $message;
        }
        header('Location: a_app.php?' . http_build_query(['page' => $page] + $query), true, 303);
        exit;
    }

    private function id(array $input, string $key): int
    {
        return (int) filter_var(Form::text($input, $key), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    }

    private function render(string $page, array $query, ?Form $form = null): void
    {
        $user = $this->user;
        $token = $_SESSION['token'];
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']);
        $values = $form->values ?? [];
        $errors = $form->errors ?? [];
        if ($user) {
            $counts = $this->pharmacy->counts();
            $firstName = explode(' ', $user['name'])[0];
        }

        if ($page === 'staff') {
            $role = Form::text($query, 'role');
            $staff = $this->pharmacy->staff(in_array($role, self::ROLES, true) ? $role : '');
            $editing = $this->pharmacy->staffMember($this->id($query, 'edit'));
            $staffValues = $values + ($editing ?: []);
        } elseif ($page === 'customers') {
            preg_match('/^.{0,100}/us', Form::text($query, 'q'), $searchText);
            $search = $searchText[0] ?? '';
            $customers = $this->pharmacy->customers($search);
            [$customers, $tablePage, $tablePages] = $this->paginate($customers, $query);
        } elseif ($page === 'prescriptions') {
            $status = Form::text($query, 'status');
            $status = in_array($status, self::STATUSES, true) ? $status : '';
            $prescriptions = $this->pharmacy->prescriptions($status);
            $id = $this->id($query, 'rx');
            $selected = null;
            foreach ($prescriptions as $index => $prescription) {
                if ((int) $prescription['id'] === $id) {
                    $selected = $prescription;
                    $query['list'] = (string) (intdiv($index, 5) + 1);
                    break;
                }
            }
            [$prescriptions, $tablePage, $tablePages] = $this->paginate($prescriptions, $query);
            $selected ??= $prescriptions[0] ?? null;
        } elseif ($page === 'riders') {
            $riders = $this->accounts->deliveryPeople();
        } elseif ($page === 'delivery') {
            $orders = $this->delivery->all();
            $deliveryEdit = $this->delivery->find($this->id($query, 'edit'));
            $deliveryOrder = $this->delivery->find($this->id($query, 'order'));
            $deliveryValues = $values + ($deliveryEdit ?: []);
        } elseif ($page === 'security') {
            $tab = Form::text($query, 'tab');
            $tab = in_array($tab, ['password', 'profile', 'sessions'], true) ? $tab : 'password';
            $profile = $values + $user;
        }

        require __DIR__ . '/../views/a_view.php';
    }

    private function paginate(array $rows, array $query): array
    {
        $pages = max(1, (int) ceil(count($rows) / 5));
        $page = min($pages, max(1, $this->id($query, 'list')));
        return [array_slice($rows, ($page - 1) * 5, 5), $page, $pages];
    }
}

 
UserSession::start();
try {
    $db = Database::connect();
    $controller = new PharmacyController(new Account($db), new Pharmacy($db), new AdminDelivery($db), new RememberCookies($db));
    $controller->run($_SERVER['REQUEST_METHOD'], $_GET, $_POST, $_FILES);
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(503);
    $message = 'Database unavailable. Check that MySQL is running and the project SQL file is imported.';
    $errorMessage = $message;
    require __DIR__ . '/../views/a_view.php';
}
