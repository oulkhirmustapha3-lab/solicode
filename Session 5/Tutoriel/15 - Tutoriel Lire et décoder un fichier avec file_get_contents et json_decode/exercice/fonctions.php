<?php
ob_start();
require 'index.php';
ob_end_clean();

echo "Nombre de livres : " . countBooks($livres) . "\n";
echo "Livres disponibles : " . count(availableBooks($livres)) . "\n";
echo "Livres depuis 2011 : " . count(booksWithDateFilter($livres, 2011)) . "\n";
echo "Livres Informatique : " . booksWithCategoryFilter($livres, 'Informatique') . "\n";