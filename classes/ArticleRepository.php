<?php
class ArticleRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function search(string $query, string $mode): array
    {
        if ($query === '') return [];
        // SQL mode is chosen from two fixed fragments, never from raw GET input.
        $sqlMode = $mode === 'boolean' ? 'IN BOOLEAN MODE' : 'IN NATURAL LANGUAGE MODE';
        $sql = "SELECT id, title, body, MATCH(title, body) AGAINST (:score $sqlMode) AS relevance
                FROM articles
                WHERE MATCH(title, body) AGAINST (:query $sqlMode) > 0
                ORDER BY relevance DESC, id ASC LIMIT 100";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['score' => $query, 'query' => $query]);
        return $stmt->fetchAll();
    }
}
