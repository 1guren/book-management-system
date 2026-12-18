
<?php

/**
 * Search and filter books.
 *
 * Supports searching by title, author, and ISBN,
 * with optional category filtering.
 */

function searchBooks(
    PDO $pdo,
    string $keyword = '',
    ?int $categoryId = null
): array {

    $conditions = [];
    $parameters = [];

    // Search by title, author, or ISBN
    if ($keyword !== '') {

        $conditions[] = "
            (
                b.title LIKE :title
                OR b.author LIKE :author
                OR b.isbn LIKE :isbn
            )
        ";

        $searchTerm = '%' . $keyword . '%';

        $parameters[':title'] = $searchTerm;
        $parameters[':author'] = $searchTerm;
        $parameters[':isbn'] = $searchTerm;
    }

    // Filter by selected category
    if ($categoryId !== null && $categoryId > 0) {

        $conditions[] = "b.category_id = :category_id";

        $parameters[':category_id'] = $categoryId;
    }

    // Base query
    $query = "
        SELECT
            b.id,
            b.title,
            b.author,
            b.isbn,
            b.category_id,
            b.year_published,
            b.quantity,
            b.created_at,
            c.name AS category_name

        FROM books b

        LEFT JOIN categories c
            ON b.category_id = c.id
    ";

    // Apply filters when present
    if (!empty($conditions)) {
        $query .= " WHERE " . implode(" AND ", $conditions);
    }

    // Sort newest books first
    $query .= "
        ORDER BY b.created_at DESC, b.id DESC
    ";

    // Prepare and execute query
    $statement = $pdo->prepare($query);

    $statement->execute($parameters);

    // Return book records
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}