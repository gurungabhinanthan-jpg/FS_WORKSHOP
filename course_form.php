<?php
// The form shared by add.php and edit.php.
// Needs: $errors, $title, $description, $levelId, $lengthInput, $levels, $buttonText
// Optional: $currentImage (path of the image already saved)
?>
<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= h($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form">

  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="100"
         value="<?= h($title) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="3"
            maxlength="255"><?= h($description) ?></textarea>

  <label for="level_id">Level</label>
  <select id="level_id" name="level_id">
    <option value="">-- Choose a level --</option>
    <?php foreach ($levels as $l): ?>
      <option value="<?= (int) $l['LevelID'] ?>"
        <?= (int) $l['LevelID'] === $levelId ? 'selected' : '' ?>>
        <?= h($l['LevelName']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="length_weeks">Length (weeks)</label>
  <input type="number" id="length_weeks" name="length_weeks"
         min="1" max="104" value="<?= h($lengthInput) ?>">

  <?php if (!empty($currentImage)): ?>
    <p>Current image:</p>
    <img class="thumb-preview" src="<?= h($currentImage) ?>" alt="Current course image">
  <?php endif; ?>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file"
         accept="image/jpeg,image/png,image/webp">

  <button type="submit"><?= h($buttonText) ?></button>
  <a href="index.php">Cancel</a>
</form>
