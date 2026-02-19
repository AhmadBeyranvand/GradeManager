<?php
// app/models/UserModel.php

require_once ROOT_PATH . '/core/Model.php';

class UserModel extends Model {
    protected string $table = 'users';

    public function findByEmail(string $email): ?array {
        return $this->findOne('email = ?', [$email]);
    }

    public function getByRole(int $roleId): array {
        return $this->findAll('role_id = ? AND is_active = 1', [$roleId], 'full_name ASC');
    }

    public function createUser(array $data): int {
        $data['password_hash'] = Auth::hashPassword($data['password']);
        unset($data['password']);
        return $this->insert($data);
    }

    public function updatePassword(int $id, string $newPassword): bool {
        return $this->update($id, ['password_hash' => Auth::hashPassword($newPassword)]);
    }

    public function updatePreferences(int $id, string $lang, bool $darkMode): bool {
        return $this->update($id, [
            'preferred_lang' => $lang,
            'dark_mode'      => (int) $darkMode,
        ]);
    }

    // Get students linked to a parent
    public function getChildrenOfParent(int $parentId): array {
        return $this->query(
            "SELECT u.id, u.full_name, u.email, c.name AS class_name
             FROM users u
             JOIN parent_student ps ON ps.student_id = u.id
             LEFT JOIN enrollments e ON e.student_id = u.id
             LEFT JOIN classes c ON c.id = e.class_id
             LEFT JOIN academic_years ay ON ay.id = e.academic_year_id AND ay.is_current = 1
             WHERE ps.parent_id = ? AND u.is_active = 1
             ORDER BY u.full_name",
            [$parentId]
        );
    }
}
