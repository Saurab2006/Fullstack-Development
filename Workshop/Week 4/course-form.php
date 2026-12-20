<?php if ($errors): ?>
<ul class="errors">
<?php foreach ($errors as $error): ?><li><?= escape($error) ?></li><?php endforeach; ?>
</ul>
<?php endif; ?>
<form method="post" enctype="multipart/form-data">
<label for="name">Course name</label>
<input id="name" name="name" required maxlength="100" value="<?= escape($name) ?>">
<label for="description">Description</label>
<textarea id="description" name="description" required maxlength="255"><?= escape($description) ?></textarea>
<label for="level">Level</label>
<select id="level" name="level" required>
<option value="">Choose a level</option>
<?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $option): ?>
<option value="<?= escape($option) ?>" <?= $level === $option ? 'selected' : '' ?>><?= escape($option) ?></option>
<?php endforeach; ?>
</select>
<label for="weeks">Duration (weeks)</label>
<input id="weeks" name="weeks" type="number" min="1" max="65535" required value="<?= escape($weeks) ?>">
<label for="image-link">Image link (optional)</label>
<input id="image-link" name="image_link" type="url" maxlength="255" placeholder="https://example.com/image.jpg" value="<?= escape($imageLink) ?>">
<p>Or choose a file below. If both are provided, the image link is used.</p>
<label for="image">Course image file (optional, JPG, PNG or WebP, up to 2 MB)</label>
<input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
<button type="submit"><?= escape($button) ?></button>
<a href="index.php#resources">Cancel</a>
</form>
