<?php  

// ===================== AUTHOR FUNCTIONS =====================

// Insert a new author into the database
function insertAuthor($pdo, $first_name, $last_name, $publisher, $specialization) {

	$sql = "INSERT INTO authors (first_name, last_name, publisher, specialization) VALUES(?,?,?,?)";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$first_name, $last_name, $publisher, $specialization]);

	if ($executeQuery) {
		return true;
	}
}

// Update an existing author record
function updateAuthor($pdo, $first_name, $last_name, $publisher, $specialization, $author_id) {

	$sql = "UPDATE authors
				SET first_name = ?,
					last_name = ?,
					publisher = ?,
					specialization = ?
				WHERE author_id = ?
			";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$first_name, $last_name, $publisher, $specialization, $author_id]);
	
	if ($executeQuery) {
		return true;
	}

}

// Delete an author and all their associated books
function deleteAuthor($pdo, $author_id) {
	$deleteAuthorBooks = "DELETE FROM books WHERE author_id = ?";
	$deleteStmt = $pdo->prepare($deleteAuthorBooks);
	$executeDeleteQuery = $deleteStmt->execute([$author_id]);

	if ($executeDeleteQuery) {
		$sql = "DELETE FROM authors WHERE author_id = ?";
		$stmt = $pdo->prepare($sql);
		$executeQuery = $stmt->execute([$author_id]);

		if ($executeQuery) {
			return true;
		}

	}
	
}

// Fetch all authors with their average book rating
function getAllAuthors($pdo) {
	$sql = "SELECT authors.*, 
				ROUND(AVG(books.book_rating)) AS rating
			FROM authors
			LEFT JOIN books ON authors.author_id = books.author_id
			GROUP BY authors.author_id";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute();

	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

// Fetch a single author by their ID with average book rating
function getAuthorByID($pdo, $author_id) {
	$sql = "SELECT authors.*, 
				ROUND(AVG(books.book_rating)) AS rating
			FROM authors
			LEFT JOIN books ON authors.author_id = books.author_id
			WHERE authors.author_id = ?
			GROUP BY authors.author_id";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$author_id]);

	if ($executeQuery) {
		return $stmt->fetch();
	}
}


// ===================== GENRE FUNCTIONS =====================

// Insert a new genre into the database
function insertGenre($pdo, $genre_name, $description) {

	$sql = "INSERT INTO genres (genre_name, description) VALUES(?,?)";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$genre_name, $description]);

	if ($executeQuery) {
		return true;
	}
}

// Update an existing genre record
function updateGenre($pdo, $genre_name, $description, $genre_id) {

	$sql = "UPDATE genres
				SET genre_name = ?,
					description = ?
				WHERE genre_id = ?
			";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$genre_name, $description, $genre_id]);
	
	if ($executeQuery) {
		return true;
	}

}

// Delete a genre and all its associated books
function deleteGenre($pdo, $genre_id) {
	$deleteGenreBooks = "DELETE FROM books WHERE genre_id = ?";
	$deleteStmt = $pdo->prepare($deleteGenreBooks);
	$executeDeleteQuery = $deleteStmt->execute([$genre_id]);

	if ($executeDeleteQuery) {
		$sql = "DELETE FROM genres WHERE genre_id = ?";
		$stmt = $pdo->prepare($sql);
		$executeQuery = $stmt->execute([$genre_id]);

		if ($executeQuery) {
			return true;
		}

	}
	
}

// Fetch all genres from the database
function getAllGenres($pdo) {
	$sql = "SELECT * FROM genres";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute();

	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

// Fetch a single genre by its ID
function getGenreByID($pdo, $genre_id) {
	$sql = "SELECT * FROM genres WHERE genre_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$genre_id]);

	if ($executeQuery) {
		return $stmt->fetch();
	}
}


// ===================== BOOK FUNCTIONS =====================

// Fetch all books by a specific author using JOIN
function getBooksByAuthor($pdo, $author_id) {
	
	$sql = "SELECT 
				books.book_id AS book_id,
				books.title AS title,
				books.edition AS edition,
				books.date_published AS date_published,
				books.description AS description,
				books.book_rating AS book_rating,
				books.date_added AS date_added,
				CONCAT(authors.first_name,' ',authors.last_name) AS author_name,
				genres.genre_name AS genre_name
			FROM books
			JOIN authors ON books.author_id = authors.author_id
			LEFT JOIN genres ON books.genre_id = genres.genre_id
			WHERE books.author_id = ? 
			ORDER BY books.title;
			";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$author_id]);
	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

// Fetch all books by a specific genre using JOIN
function getBooksByGenre($pdo, $genre_id) {
	
	$sql = "SELECT 
				books.book_id AS book_id,
				books.title AS title,
				books.edition AS edition,
				books.date_published AS date_published,
				books.description AS description,
				books.book_rating AS book_rating,
				books.date_added AS date_added,
				CONCAT(authors.first_name,' ',authors.last_name) AS author_name,
				genres.genre_name AS genre_name
			FROM books
			JOIN genres ON books.genre_id = genres.genre_id
			LEFT JOIN authors ON books.author_id = authors.author_id
			WHERE books.genre_id = ? 
			ORDER BY books.title;
			";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$genre_id]);
	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

// Insert a new book into the database
function insertBook($pdo, $title, $edition, $date_published, $description, $book_rating, $author_id, $genre_id) {
	$sql = "INSERT INTO books (title, edition, date_published, description, book_rating, author_id, genre_id) VALUES (?,?,?,?,?,?,?)";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$title, $edition, $date_published, $description, $book_rating, $author_id, $genre_id]);
	if ($executeQuery) {
		return true;
	}

}

// Fetch a single book by its ID using JOIN
function getBookByID($pdo, $book_id) {
	$sql = "SELECT 
				books.book_id AS book_id,
				books.title AS title,
				books.edition AS edition,
				books.date_published AS date_published,
				books.description AS description,
				books.book_rating AS book_rating,
				books.date_added AS date_added,
				books.author_id AS author_id,
				books.genre_id AS genre_id,
				CONCAT(authors.first_name,' ',authors.last_name) AS author_name,
				genres.genre_name AS genre_name
			FROM books
			LEFT JOIN authors ON books.author_id = authors.author_id
			LEFT JOIN genres ON books.genre_id = genres.genre_id
			WHERE books.book_id = ?";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$book_id]);
	if ($executeQuery) {
		return $stmt->fetch();
	}
}

// Update an existing book record
function updateBook($pdo, $title, $edition, $date_published, $description, $book_rating, $book_id) {
	$sql = "UPDATE books
			SET title = ?,
				edition = ?,
				date_published = ?,
				description = ?,
				book_rating = ?
			WHERE book_id = ?
			";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$title, $edition, $date_published, $description, $book_rating, $book_id]);

	if ($executeQuery) {
		return true;
	}
}

// Delete a single book by its ID
function deleteBook($pdo, $book_id) {
	$sql = "DELETE FROM books WHERE book_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$book_id]);
	if ($executeQuery) {
		return true;
	}
}



?>
