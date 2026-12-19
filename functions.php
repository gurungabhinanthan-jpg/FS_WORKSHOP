<?php

/* Escapes a value before it is printed in HTML */
function h($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/* Returns "1 week" or "6 weeks" from a number */
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

/* Picks the image for a course card:
   uploaded file first, then the old static image, then a placeholder */
function courseImageSrc($row) {
  if (!empty($row['ThumbnailFile'])) {
    return 'uploads/' . rawurlencode($row['ThumbnailFile']);
  }
  if (!empty($row['ImagePath'])) {
    return implode('/', array_map('rawurlencode', explode('/', $row['ImagePath'])));
  }
  return 'image/placeholder.png';
}
