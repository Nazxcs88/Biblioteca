<?php 

require_once 'dbConfig.php'; 
require_once 'models.php';

// ===================== AUTHOR HANDLERS =====================

// Handle inserting a new author
if (isset($_POST['insertAuthorBtn'])) {

	$query = insertAuthor($pdo, $_POST['firstName'], 
		$_POST['lastName'], $_POST['publisher'], $_POST['specialization']);

	if ($query) {
		header("Location: ../index.php");
	}
	else {
		echo "Insertion failed";
	}

}

// Handle updating an existing author
if (isset($_POST['editAuthorBtn'])) {
	$query = updateAuthor($pdo, $_POST['firstName'], $_POST['lastName'], 
		$_POST['publisher'], $_POST['specialization'], $_GET['author_id']);

	if ($query) {
		header("Location: ../index.php");
	}

	else {
		echo "Edit failed";
	}

}

// Handle deleting an author
if (isset($_POST['deleteAuthorBtn'])) {
	$query = deleteAuthor($pdo, $_GET['author_id']);

	if ($query) {
		header("Location: ../index.php");
	}

	else {
		echo "Deletion failed";
	}
}


// ===================== GENRE HANDLERS =====================

// Handle inserting a new genre
if (isset($_POST['insertGenreBtn'])) {

	$query = insertGenre($pdo, $_POST['genreName'], $_POST['description']);

	if ($query) {
		header("Location: ../index.php");
	}
	else {
		echo "Insertion failed";
	}

}

// Handle updating an existing genre
if (isset($_POST['editGenreBtn'])) {
	$query = updateGenre($pdo, $_POST['genreName'], $_POST['description'], $_GET['genre_id']);

	if ($query) {
		header("Location: ../index.php");
	}
	else {
		echo "Edit failed";
	}

}

// Handle deleting a genre
if (isset($_POST['deleteGenreBtn'])) {
	$query = deleteGenre($pdo, $_GET['genre_id']);

	if ($query) {
		header("Location: ../index.php");
	}
	else {
		echo "Deletion failed";
	}
}


// ===================== BOOK HANDLERS =====================

// Handle inserting a new book
if (isset($_POST['insertNewBookBtn'])) {
	$query = insertBook($pdo, $_POST['title'], $_POST['edition'], $_POST['datePublished'], $_POST['description'], $_POST['bookRating'], $_GET['author_id'], $_POST['genreId']);

	if ($query) {
		header("Location: ../viewbooks.php?author_id=" .$_GET['author_id']);
	}
	else {
		echo "Insertion failed";
	}
}

// Handle updating an existing book
if (isset($_POST['editBookBtn'])) {
	$query = updateBook($pdo, $_POST['title'], $_POST['edition'], $_POST['datePublished'], $_POST['description'], $_POST['bookRating'], $_GET['book_id']);

	if ($query) {
		header("Location: ../viewbooks.php?author_id=" .$_GET['author_id']);
	}
	else {
		echo "Update failed";
	}

}

// Handle deleting a book
if (isset($_POST['deleteBookBtn'])) {
	$query = deleteBook($pdo, $_GET['book_id']);

	if ($query) {
		header("Location: ../viewbooks.php?author_id=" .$_GET['author_id']);
	}
	else {
		echo "Deletion failed";
	}
}



?>
