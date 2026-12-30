<?php
declare(strict_types=1);

trait AdminStaffActions
{
    private function submitStaff(string $action, Form $form, array $post, array &$query): void
    {
        $id = $this->id($post, 'id');
        if ($action === 'staff-delete') {
            $message = $this->pharmacy->deleteStaff($id) ? 'Invitation removed.' : 'Only an existing invitation can be removed.';
            $this->redirect('staff', $message);
        }

        if (Form::text($post, 'id') !== '' && (!$id || !$this->pharmacy->staffMember($id))) {
            $this->redirect('staff', 'This staff record no longer exists.');
        }
        if ($id) {
            $query['edit'] = (string) $id;
        }
        $form->name();
        $form->choice('role', self::ROLES);
        $form->field('branch', 'a branch', 100);
        $form->mobile();
        $form->email();
        if (!$form->errors) {
            try {
                $this->pharmacy->saveStaff($id, $form->values);
                $this->redirect('staff', $id ? 'Staff details saved.' : 'Staff invitation recorded.');
            } catch (PDOException $exception) {
                if ((string) $exception->getCode() !== '23000') {
                    throw $exception;
                }
                $form->errors['email'] = 'That email is already used by a staff member.';
            }
        }
    }
}
