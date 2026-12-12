<?php
require_once __DIR__ . "/../includes/search.php";
class StudentRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Both queries share one WHERE clause, so counts and pages use identical filters.
    private function searchCondition(string $query, string $department, string $scope): array
    {
        $conditions = []; $params = [];
        if ($query !== '') {
            $term = '%' . strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $params['name'] = $term;
            if ($scope === 'name') {
                $conditions[] = "name LIKE :name ESCAPE '!'";
            } else {
                $conditions[] = "(name LIKE :name ESCAPE '!' OR email LIKE :email ESCAPE '!' OR department LIKE :dept_text ESCAPE '!')";
                $params['email'] = $term;
                $params['dept_text'] = $term;
            }
        }
        $department = departmentFilter($department);
        if ($department !== '') {
            $conditions[] = 'department = :department';
            $params['department'] = $department;
        }
        return [$conditions ? ' WHERE ' . implode(' AND ', $conditions) : '', $params];
    }

    public function countMatching(string $query = '', string $department = '', string $scope = 'all'): int
    {
        [$where, $params] = $this->searchCondition($query, $department, $scope);
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM students' . $where);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function page(string $query, string $sort, string $direction, int $limit, int $offset, string $department = '', string $scope = 'all'): array
    {
        $sort = in_array($sort, ['name', 'created_at'], true) ? $sort : 'created_at';
        $direction = in_array($direction, ['ASC', 'DESC'], true) ? $direction : 'DESC';
        if ($limit < 1 || $limit > 50 || $offset < 0) throw new InvalidArgumentException('Invalid LIMIT/OFFSET.');
        [$where, $params] = $this->searchCondition($query, $department, $scope);
        $sql = 'SELECT * FROM students' . $where . ' ORDER BY ' . $sort . ' ' . $direction . ', id ' . $direction . ' LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM students WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $student = $stmt->fetch();
        return $student === false ? null : $student;
    }

    public function create(array $student): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO students (name, email, phone, department) VALUES (:name, :email, :phone, :department)');
        $stmt->execute($this->values($student));
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $student): void
    {
        $stmt = $this->pdo->prepare('UPDATE students SET name = :name, email = :email, phone = :phone, department = :department WHERE id = :id');
        $stmt->execute($this->values($student) + ['id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM students WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    private function values(array $student): array
    {
        return [
            'name' => $student['name'], 'email' => $student['email'],
            'phone' => $student['phone'] === '' ? null : $student['phone'],
            'department' => $student['department'],
        ];
    }
}
