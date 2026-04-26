<?php require_once 'core/models.php'; ?>
<?php require_once 'core/dbConfig.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Biblioteca — Genre Collection</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>

	<!-- Library Header -->
	<div class="library-header">
		<h1>Biblioteca</h1>
		<p>A Curated Collection of Authors, Genres & Books</p>
		<div class="header-nav">
			<a href="index.php">← Return to Library</a>
		</div>
	</div>

	<div class="main-container">

		<?php $getGenreByID = getGenreByID($pdo, $_GET['genre_id']); ?>

		<h2 class="section-title">
			Genre: <?php echo $getGenreByID['genre_name']; ?>
		</h2>

		<p style="color: var(--ink-light); margin-bottom: 25px; font-size: 1.05em;">
			<?php echo $getGenreByID['description']; ?>
		</p>

		<!-- ===================== BOOKS TABLE ===================== -->
		<?php $getBooksByGenre = getBooksByGenre($pdo, $_GET['genre_id']); ?>

		<?php if (count($getBooksByGenre) > 0) { ?>
		<table class="books-table">
			<thead>
				<tr>
					<th>ID</th>
					<th>Title</th>
					<th>Edition</th>
					<th>Author</th>
					<th>Published</th>
					<th>Rating</th>
					<th>Date Added</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($getBooksByGenre as $row) { ?>
				<tr>
					<td><?php echo $row['book_id']; ?></td>
					<td><strong><?php echo $row['title']; ?></strong></td>
					<td><?php echo $row['edition']; ?></td>
					<td><?php echo $row['author_name']; ?></td>
					<td><?php echo $row['date_published']; ?></td>
					<td>
						<span class="rating">
							<?php 
								$r = intval($row['book_rating']);
								for ($i = 0; $i < $r; $i++) { echo "★"; }
								for ($i = $r; $i < 5; $i++) { echo "☆"; }
							?>
						</span>
					</td>
					<td><?php echo $row['date_added']; ?></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
		<?php } else { ?>
		<div class="empty-state">
			No books in this genre yet.
		</div>
		<?php } ?>

	</div>

</body>
</html>
