<?php
declare(strict_types=1);

final class Pharmacy
{
    public function __construct(private PDO $db)
    {
    }

    public function counts(): array
    {
        return $this->db->query(
            "SELECT
                (SELECT COUNT(*) FROM staff WHERE role = 'Salesperson' AND status = 'Active') AS salespeople,
                (SELECT COUNT(*) FROM staff WHERE role = 'Pharmacist' AND status = 'Active') AS pharmacists,
                (SELECT COUNT(*) FROM prescriptions WHERE status = 'Pending') AS pending,
                (SELECT COUNT(*) FROM customers) AS customers"
        )->fetch();
    }

    public function staff(string $role): array
    {
        if ($role === '') {
            return $this->db->query('SELECT * FROM staff ORDER BY id DESC')->fetchAll();
        }
        $statement = $this->db->prepare('SELECT * FROM staff WHERE role = ? ORDER BY id DESC');
        $statement->execute([$role]);
        return $statement->fetchAll();
    }

    public function staffMember(int $id): array|false
    {
        $statement = $this->db->prepare('SELECT * FROM staff WHERE id = ?');
        $statement->execute([$id]);
        return $statement->fetch();
    }

    public function saveStaff(int $id, array $staff): void
    {
        $fields = [$staff['name'], $staff['role'], $staff['branch'], $staff['mobile'], $staff['email']];
        if ($id === 0) {
            $statement = $this->db->prepare('INSERT INTO staff (name, role, branch, mobile, email) VALUES (?, ?, ?, ?, ?)');
        } else {
            $statement = $this->db->prepare('UPDATE staff SET name = ?, role = ?, branch = ?, mobile = ?, email = ? WHERE id = ?');
            $fields[] = $id;
        }
        $statement->execute($fields);
    }

    public function deleteStaff(int $id): bool
    {
        $statement = $this->db->prepare("DELETE FROM staff WHERE id = ? AND status = 'Invited'");
        $statement->execute([$id]);
        return $statement->rowCount() === 1;
    }

    public function customers(string $search): array
    {
        $statement = $this->db->prepare(
            "SELECT * FROM customers
             WHERE name LIKE ? ESCAPE '!' OR mobile LIKE ? ESCAPE '!' OR email LIKE ? ESCAPE '!'
             ORDER BY id"
        );
        $term = '%' . strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $statement->execute([$term, $term, $term]);
        return $statement->fetchAll();
    }

    public function prescriptions(string $status): array
    {
        $statement = $this->db->prepare(
            'SELECT p.id, p.reference, p.submitted_at, p.status, p.file_name, p.file_mime, c.name
             FROM prescriptions p JOIN customers c ON c.id = p.customer_id
             WHERE (? = \'\' OR p.status = ?) ORDER BY p.id DESC'
        );
        $statement->execute([$status, $status]);
        return $statement->fetchAll();
    }

    public function review(int $id, string $status): bool
    {
        $statement = $this->db->prepare("UPDATE prescriptions SET status = ? WHERE id = ? AND status = 'Pending'");
        $statement->execute([$status, $id]);
        return $statement->rowCount() === 1;
    }

    public function attach(int $id, string $name, string $mime, string $content): bool
    {
        $statement = $this->db->prepare(
            "UPDATE prescriptions SET file_name = ?, file_mime = ?, file_content = ? WHERE id = ? AND status = 'Pending'"
        );
        $statement->bindValue(1, $name);
        $statement->bindValue(2, $mime);
        $statement->bindValue(3, $content, PDO::PARAM_LOB);
        $statement->bindValue(4, $id, PDO::PARAM_INT);
        $statement->execute();
        return $statement->rowCount() === 1;
    }

    public function attachmentFitsDatabase(int $bytes): bool
    {
        $packetLimit = (int) $this->db->query('SELECT @@SESSION.max_allowed_packet')->fetchColumn();
        return $bytes + 65536 < $packetLimit;
    }

    public function attachment(int $id): array|false
    {
        $statement = $this->db->prepare('SELECT file_name, file_mime, file_content FROM prescriptions WHERE id = ? AND file_content IS NOT NULL');
        $statement->execute([$id]);
        return $statement->fetch();
    }
}
