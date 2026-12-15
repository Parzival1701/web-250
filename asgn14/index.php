<?php
declare(strict_types=1);

// This application builds PHP code as TEXT. It never connects to a database.
// Escape anything displayed in HTML, including the generated code itself.
function h(string $value): string
{
  return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// A form normally sends strings. This also handles a malformed array input kindly.
function readPostText(string $key, array &$errors): string
{
  $value = $_POST[$key] ?? '';
  if (!is_string($value)) {
    $errors[] = 'Please enter ordinary text in each form field.';
    return '';
  }
  return trim($value);
}

// Placeholders represent VALUES, not table or column names. Restrict names first.
// These classroom rules deliberately support simple MySQL identifiers only.
function validateNames(string $tableName, string $fieldList): array
{
  $pattern = '/^[A-Za-z_][A-Za-z0-9_]{0,63}$/D';
  if (preg_match($pattern, $tableName) !== 1) {
    throw new InvalidArgumentException('Table name: use 1–64 letters, numbers, or underscores, starting with a letter or underscore.');
  }
  if ($fieldList === '') {
    throw new InvalidArgumentException('Enter at least one field name. Try common_name, scientific_name.');
  }
  if (strlen($fieldList) > 512) {
    throw new InvalidArgumentException('Keep the complete field list to 512 characters or fewer.');
  }

  $fields = array_map('trim', explode(',', $fieldList));
  if (count($fields) > 12) {
    throw new InvalidArgumentException('Keep this small tool to 12 fields or fewer.');
  }

  $seen = [];
  foreach ($fields as $field) {
    // Do not silently discard empty items: a double comma may be a mistake.
    if ($field === '') {
      throw new InvalidArgumentException('A field name is missing. Remove extra commas or fill in the missing name.');
    }
    if (preg_match($pattern, $field) !== 1) {
      throw new InvalidArgumentException('Each field needs 1–64 letters, numbers, or underscores, starting with a letter or underscore.');
    }
    $comparisonName = strtolower($field);
    if (in_array($comparisonName, $seen, true)) {
      throw new InvalidArgumentException('Each field should appear only once. Check for repeated names.');
    }
    $seen[] = $comparisonName;
  }
  return $fields;
}

// Generate PHP code as a string. This function never executes the generated code.
function generateSnippet(string $tableName, string $fieldList, string $operation = 'insert'): string
{
  $tableName = trim($tableName);
  $fields = validateNames($tableName, trim($fieldList));

  // Only allow the two operations supported by this tool.
  if (!in_array($operation, ['insert', 'select'], true)) {
    throw new InvalidArgumentException('Please select INSERT or SELECT by ID.');
  }

  // Build the column list using the validated field names.
  $columns = [];

  foreach ($fields as $field) {
    $columns[] = '`' . $field . '`';
  }

  // Build the SELECT statement.
  if ($operation === 'select') {
    $sql = 'SELECT ' . implode(', ', $columns)
      . ' FROM `' . $tableName . '`'
      . ' WHERE `id` = :lookup_id';

    // Generate the PHP code as text, including an example ID.
    $code = '$sql = ' . var_export($sql, true) . ";\n\n";
    $code .= "// Example ID: replace 1 with the ID you want to retrieve.\n";
    $code .= '$values = [\'lookup_id\' => 1];' . "\n\n";

    $code .= '$stmt = $pdo->prepare($sql);' . "\n";
    $code .= '$stmt->execute($values);' . "\n";
    $code .= '$row = $stmt->fetch(PDO::FETCH_ASSOC);';

    return $code;
  }

  // Build the INSERT column list and matching named placeholders.
  $placeholders = [];

  foreach ($fields as $field) {
    $placeholders[] = ':p_' . $field;
  }

  $sql = 'INSERT INTO `' . $tableName . '` ('
    . implode(', ', $columns)
    . ') VALUES ('
    . implode(', ', $placeholders)
    . ')';

  // Begin generating the INSERT PHP code as text.
  $code = '$sql = ' . var_export($sql, true) . ";\n\n";
  $code .= '$values = [' . "\n";

  // Give every placeholder a matching array key and example value.
  foreach ($fields as $field) {
    $placeholder = 'p_' . $field;
    $code .= "    '" . $placeholder . "' => 'REPLACE_ME',\n";
  }

  $code .= "];\n\n";

  // Generate the PDO prepared statement and execution lines.
  $code .= '$stmt = $pdo->prepare($sql);' . "\n";
  $code .= '$stmt->execute($values);';

  return $code;
}

// Default form values.
$tableName = 'birds';
$fieldList = 'common_name, scientific_name';
$operation = 'insert';
$snippet = '';
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  $tableName = readPostText('table_name', $errors);
  $fieldList = readPostText('fields', $errors);
  $operation = readPostText('operation', $errors);

  if ($errors === []) {
    try {
      $snippet = generateSnippet($tableName, $fieldList, $operation);
    } catch (InvalidArgumentException $exception) {
      $errors[] = $exception->getMessage();
    }
  }
  // An invalid request leaves $snippet empty so previous output cannot linger.
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/styles.css">
  <title>PDO Generator</title>
</head>

<body>
  <main>
    <p>WEB 250</p>
    <h1>PDO generator</h1>
    <p>Give the repetitive typing to your toolbox. Enter a table and its fields, then generate a PHP/PDO snippet.</p>
    <p>This tool displays code as text. It does not connect to MySQL or change any records. Generated snippets need your existing <code>$pdo</code> connection and matching table fields before use.</p>
    <p><strong>Starter status:</strong> Generate INSERT or SELECT by ID snippets using your validated table and field names.</p>

    <?php if ($errors !== []): ?>
      <div role="alert">
        <strong>One small fix:</strong>
        <ul>
          <?php foreach (array_unique($errors) as $error): ?>
            <li><?= h($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="index.php">
      <p>
        <label for="table-name">Table name</label><br>
        <input id="table-name" name="table_name" size="32" value="<?= h($tableName) ?>" maxlength="64" required aria-describedby="name-help"><br>
        <small id="name-help">Use letters, numbers, and underscores; start with a letter or underscore. Maximum 64 characters per name.</small>
      </p>

      <p>
        <label for="fields">Field names, separated by commas</label><br>
        <input id="fields" name="fields" size="60" value="<?= h($fieldList) ?>" maxlength="512" required aria-describedby="field-help"><br>
        <small id="field-help">Try common_name, scientific_name. Maximum 12 fields and 512 characters total.</small>
      </p>

      <p>
        <label for="operation">Operation</label><br>
        <select id="operation" name="operation">
          <option value="insert" <?= $operation === 'insert' ? 'selected' : '' ?>>INSERT</option>
          <option value="select" <?= $operation === 'select' ? 'selected' : '' ?>>SELECT by ID</option>
        </select>
      </p>

      <div>
        <button type="submit">Generate code</button>
        <a href="index.php">Reset example</a>
      </div>
    </form>

    <h2>Your snippet</h2>
    <p>
      <label for="generated-code">Generated PHP code</label><br>
      <textarea id="generated-code" rows="15" cols="90" readonly spellcheck="false" placeholder="Your generated code will appear here."><?= h($snippet) ?></textarea>
    </p>

    <p>
      <button type="button" id="copy-code">Copy code</button>
      <button type="button" id="download-code">Download .txt</button>
      <span id="copy-status" role="status" aria-live="polite"></span>
      <span id="download-status" role="status" aria-live="polite"></span>
    </p>

    <p><small>Paste the snippet inside an existing PHP block. Replace its example values before using it.</small></p>
    <p>Make it yours: give your tool a name, make one repetitive task easier, and, if you like, add your own CSS.</p>
  </main>

  <script>
    // Get the output, buttons, and message elements.
    const codeOutput = document.getElementById('generated-code');
    const copyButton = document.getElementById('copy-code');
    const copyStatus = document.getElementById('copy-status');
    const downloadButton = document.getElementById('download-code');
    const downloadStatus = document.getElementById('download-status');

    // Copy the complete generated snippet when the button is clicked.
    copyButton.addEventListener('click', async function() {
      // Do not try to copy an empty output.
      if (codeOutput.value === '') {
        copyStatus.textContent = 'Generate code first.';
        return;
      }

      try {
        // The Clipboard API requires a supported browser context.
        if (!navigator.clipboard || !navigator.clipboard.writeText) {
          throw new Error('Clipboard access is unavailable.');
        }

        await navigator.clipboard.writeText(codeOutput.value);

        // Show success only after the browser confirms the copy.
        copyStatus.textContent = 'Code copied successfully!';
      } catch (error) {
        // If copying fails, select the output for manual copying.
        codeOutput.focus();
        codeOutput.select();
        codeOutput.setSelectionRange(0, codeOutput.value.length);

        copyStatus.textContent = 'Press Ctrl+C or Command+C to copy.';
      }
    });

    // Download the generated snippet as a plain text file.
    downloadButton.addEventListener('click', function() {
      // Do not download an empty output.
      if (codeOutput.value === '') {
        downloadStatus.textContent = 'Generate code first.';
        return;
      }

      // Create a text file containing the generated code.
      const file = new Blob([codeOutput.value], {
        type: 'text/plain;charset=utf-8'
      });

      // Create a temporary URL for the file.
      const fileURL = URL.createObjectURL(file);

      // Create a temporary link that starts the download.
      const downloadLink = document.createElement('a');
      downloadLink.href = fileURL;
      downloadLink.download = 'pdo-snippet.txt';

      // Add the link, click it, and remove it from the page.
      document.body.appendChild(downloadLink);
      downloadLink.click();
      document.body.removeChild(downloadLink);

      // Release the temporary URL.
      URL.revokeObjectURL(fileURL);

      downloadStatus.textContent = 'Download started: pdo-snippet.txt';
    });
  </script>

</body>

</html>
