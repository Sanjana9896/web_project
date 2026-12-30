<?php
declare(strict_types=1);

trait AdminAuthActions
{
    private function submitAuth(string $action, Form $form, array $post, bool $ajaxLogin): void
    {
        if ($action === 'forgot') {
            $email = $form->email();
            if (!$form->errors) {
                $this->accounts->requestRecovery($email);
                $this->redirect('login', 'Recovery request recorded if the address matches a local account.');
            }
            return;
        }

        $username = $form->username();
        $password = $form->password('password', $action === 'register');
        if ($action === 'register') {
            $name = $form->name();
            $email = $form->email();
            $form->values['terms'] = Form::text($post, 'terms');
            if ($form->values['terms'] !== '1') {
                $form->errors['terms'] = 'Accept the terms to continue.';
            }
            if ($form->errors) {
                return;
            }
            try {
                $id = $this->accounts->create($name, $email, $username, $password);
                $this->signIn($this->accounts->find($id), false);
                $this->redirect('overview', 'Account created. Welcome to MediCare!');
            } catch (PDOException $exception) {
                if ((string) $exception->getCode() !== '23000') {
                    throw $exception;
                }
                $form->errors['username'] = 'That username or email is already in use.';
            }
            return;
        }

        $form->values['remember'] = Form::text($post, 'remember');
        if (!$form->errors) {
            $account = $this->accounts->authenticate($username, $password);
            if ($account) {
                $this->signIn($account, $form->values['remember'] === '1');
                if (!$ajaxLogin) {
                    if ($account['role'] === 'delivery') {
                        header('Location: d_rider.php', true, 303);
                        exit;
                    }
                    if ($account['role'] === 'salesperson') {
                        header('Location: salesperson/', true, 303);
                        exit;
                    }
                    $this->redirect('overview');
                }
                return;
            }
            $form->errors['password'] = 'Username or password is incorrect.';
        }
    }

    private function signIn(array $account, bool $remember): void
    {
        UserSession::signIn($account);
        $this->user = $account;
        if ($remember) {
            $this->cookies->issue((int) $account['id']);
        } else {
            $this->cookies->forget();
        }
    }
}
