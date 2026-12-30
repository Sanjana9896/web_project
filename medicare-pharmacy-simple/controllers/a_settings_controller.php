<?php
declare(strict_types=1);

trait AdminSettingsActions
{
    private function submitSettings(string $action, Form $form): void
    {
        if ($action === 'profile') {
            $name = $form->name();
            $email = $form->email();
            $username = $form->username();
            if (!$form->errors) {
                try {
                    $this->accounts->updateProfile((int) $this->user['id'], $name, $email, $username);
                    $this->redirect('security', 'Profile details saved.', ['tab' => 'profile']);
                } catch (PDOException $exception) {
                    if ((string) $exception->getCode() !== '23000') {
                        throw $exception;
                    }
                    $form->errors['username'] = 'That username or email is already in use.';
                }
            }
            return;
        }

        $current = $form->password('current');
        $password = $form->password('password', true);
        $confirm = $form->password('confirm');
        if (!password_verify($current, $this->user['password_hash'])) {
            $form->errors['current'] = 'Current password is incorrect.';
        }
        if ($password !== $confirm) {
            $form->errors['confirm'] = 'The new passwords do not match.';
        }
        if (!$form->errors) {
            $updated = $this->accounts->updatePassword($this->user, $password);
            if ($updated) {
                $this->cookies->revokeAll((int) $this->user['id']);
                $this->signIn($this->accounts->find((int) $this->user['id']), false);
            }
            $this->redirect('security', $updated ? 'Password updated.' : 'Password changed in another request. Sign in again.');
        }
    }
}
