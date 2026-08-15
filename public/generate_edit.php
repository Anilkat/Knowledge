<?php
$createFile = __DIR__ . '/../resources/views/books/create.blade.php';
$editFile = __DIR__ . '/../resources/views/books/edit.blade.php';

$content = file_get_contents($createFile);

$replacements = [
    "@section('title', 'Add New Book')" => "@section('title', 'Edit Book: ' . \$book->title)",
    "action=\"{{ route('books.store') }}\"" => "action=\"{{ route('books.update', \$book->id) }}\"",
    "@csrf" => "@csrf\n                    @method('PUT')",
    "old('book_code', 'BK-' . strtoupper(substr(md5(uniqid()), 0, 6)))" => "old('book_code', \$book->book_code)",
    "old('isbn')" => "old('isbn', \$book->isbn)",
    "old('title')" => "old('title', \$book->title)",
    "old('subtitle')" => "old('subtitle', \$book->subtitle)",
    "old('author_id')" => "old('author_id', \$book->author_id)",
    "old('publisher_id')" => "old('publisher_id', \$book->publisher_id)",
    "old('subject_id')" => "old('subject_id', \$book->subject_id)",
    "old('category_id')" => "old('category_id', \$book->category_id)",
    "old('location_id')" => "old('location_id', \$book->location_id)",
    "old('edition')" => "old('edition', \$book->edition)",
    "old('language', 'English')" => "old('language', \$book->language)",
    "old('publication_year')" => "old('publication_year', \$book->publication_year)",
    "old('pages')" => "old('pages', \$book->pages)",
    "old('description')" => "old('description', \$book->description)",
    "old('keywords')" => "old('keywords', \$book->keywords)",
    "old('total_copies', 1)" => "old('total_copies', \$book->total_copies)",
    ">Save Book Record<" => ">Update Book Record<",
];

$newContent = str_replace(array_keys($replacements), array_values($replacements), $content);

file_put_contents($editFile, $newContent);
echo "Edit view created.";
