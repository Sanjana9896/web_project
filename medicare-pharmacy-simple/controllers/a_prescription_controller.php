<?php
declare(strict_types=1);

trait AdminPrescriptionActions
{
    private function submitPrescription(string $action, Form $form, array $post, array $files, array &$query): void
    {
        $id = $this->id($post, 'id');
        if (!$id) {
            $this->redirect('prescriptions', 'Select a prescription first.');
        }
        $query['rx'] = (string) $id;
        if ($action === 'review') {
            $status = $form->choice('status', ['Approved', 'Rejected']);
            if (!$form->errors) {
                $updated = $this->pharmacy->review($id, $status);
                $this->redirect('prescriptions', $updated ? "Prescription marked $status." : 'Only pending prescriptions can be reviewed.', ['rx' => $id]);
            }
            return;
        }

        $file = $files['prescription'] ?? [];
        $path = $file['tmp_name'] ?? '';
        if (($file['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($path) || !is_uploaded_file($path)
            || $file['size'] < 1 || $file['size'] > 10 * 1024 * 1024) {
            $form->errors['prescription'] = 'Choose a JPG, PNG or PDF up to 10 MB.';
            return;
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
        $content = file_get_contents($path);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'application/pdf'], true) || $content === false) {
            $form->errors['prescription'] = 'Choose a readable JPG, PNG or PDF.';
            return;
        }
        $name = basename(str_replace('\\', '/', (string) $file['name']));
        if (!preg_match('/^[^\p{C}]{1,180}$/uD', $name)) {
            $form->errors['prescription'] = 'Use a filename of up to 180 characters.';
            return;
        }
        if (!$this->pharmacy->attachmentFitsDatabase(strlen($content))) {
            $form->errors['prescription'] = 'The database attachment limit is too low. Set MySQL max_allowed_packet to 16M and try again.';
            return;
        }
        $saved = $this->pharmacy->attach($id, $name, $mime, $content);
        $this->redirect('prescriptions', $saved ? 'Prescription file saved.' : 'No attachment change was saved.', ['rx' => $id]);
    }

    private function download(int $id): void
    {
        $file = $this->pharmacy->attachment($id);
        if (!$file) {
            http_response_code(404);
            $message = 'Prescription attachment not found.';
            $errorMessage = $message;
            require __DIR__ . '/../views/a_view.php';
            return;
        }
        $extension = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'][$file['file_mime']];
        header('Content-Type: ' . $file['file_mime']);
        header("Content-Disposition: attachment; filename=\"prescription-$id.$extension\"; filename*=UTF-8''" . rawurlencode($file['file_name']));
        echo $file['file_content'];
    }
}
