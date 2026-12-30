<?php
declare(strict_types=1);

trait AdminDeliveryActions
{
    private function submitDelivery(string $action, Form $form, array $post, array &$query): void
    {
        $id = $this->id($post, 'id');
        if ($action === 'delivery-delete') {
            $this->redirect('delivery', $this->delivery->delete($id) ? 'Order deleted.' : 'Order not found.');
        }
        if ($action === 'delivery-confirm') {
            $error = $this->delivery->confirm($id, Form::text($post, 'otp'));
            if (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') {
                $this->json($error ? ['errors' => ['otp' => $error]] : ['redirect' => 'a_app.php?page=delivery&order=' . $id], $error ? 422 : 200);
                exit;
            }
            $this->redirect('delivery', $error ?: 'Delivery confirmed.', ['order' => $id]);
        }
        if (Form::text($post, 'id') !== '' && (!$id || !$this->delivery->find($id))) {
            $this->redirect('delivery', 'Order not found.');
        }
        if ($id) {
            $query['edit'] = (string) $id;
        }
        $form->field('order_code', 'an order code', 20, '/^[A-Za-z0-9_-]+$/D');
        $form->field('customer_name', 'a customer name', 100);
        $form->field('address', 'an address', 200);
        $form->mobile('phone');
        $form->field('items', 'item details', 100);
        $otp = Form::text($post, 'otp');
        if ((!$id || $otp !== '') && !preg_match('/^[0-9]{4}$/D', $otp)) {
            $form->errors['otp'] = 'Enter exactly four digits.';
        }
        if (!$form->errors) {
            try {
                $this->delivery->save($id, $form->values, $otp);
                $this->redirect('delivery', $id ? 'Order updated.' : 'Order created.');
            } catch (PDOException $error) {
                if ((string) $error->getCode() !== '23000') {
                    throw $error;
                }
                $form->errors['order_code'] = 'This order code already exists.';
            }
        }
    }
}
