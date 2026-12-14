<?php
declare(strict_types=1);

const INQUIRY_FIELDS = [
    'full_name' => ['Full Name', 120],
    'email' => ['Email Address', 254],
    'phone' => ['Contact Number', 40],
    'company' => ['Company Name', 150],
    'service' => ['Service Interested In', 40],
    'budget' => ['Project Budget', 120],
    'requirements' => ['Project Description / Requirements', 6000],
];

function validateInquiry(): array
{
    $fields = [];
    $errors = [];
    foreach (INQUIRY_FIELDS as $key => [$label, $max]) {
        $fields[$key] = textValue($_POST, $key);
        if (length($fields[$key]) > $max) {
            $errors[$key] = $label . ' must be ' . $max . ' characters or fewer.';
        }
    }
    foreach (['full_name', 'email', 'phone', 'service', 'requirements'] as $required) {
        if ($fields[$required] === '') {
            $errors[$required] = INQUIRY_FIELDS[$required][0] . ' is required.';
        }
    }
    if ($fields['email'] !== '' && !filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }
    $digits = preg_replace('/\D/', '', $fields['phone']);
    if ($fields['phone'] !== '' && (
        !preg_match('/^[+\d() .-]+$/D', $fields['phone']) || strlen($digits) < 7 || strlen($digits) > 15
    )) {
        $errors['phone'] = 'Enter a valid contact number.';
    }
    if ($fields['service'] !== '' && !isset(INQUIRY_SERVICES[$fields['service']])) {
        $errors['service'] = 'Choose one of the services listed.';
    }
    return [$fields, $errors];
}

function validateAttachment(array $upload): array
{
    $error = $upload['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'] ?? '') ||
        $upload['size'] < 1 || $upload['size'] > 5 * 1024 * 1024) {
        throw new InvalidArgumentException('Choose a file between 1 byte and 5 MB.');
    }

    $allowed = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
    if (!isset($allowed[$type])) {
        throw new InvalidArgumentException('Attach a PDF, JPG, PNG, or WebP file.');
    }
    $stem = pathinfo(basename(str_replace('\\', '/', $upload['name'])), PATHINFO_FILENAME);
    $name = trim(preg_replace('/[^a-zA-Z0-9_. -]/', '_', $stem), '. ');
    $name = substr($name ?: 'attachment', 0, 180) . '.' . $allowed[$type];
    $contents = file_get_contents($upload['tmp_name']);
    if ($contents === false) {
        throw new RuntimeException('Unable to read attachment.');
    }
    return [$name, $contents];
}

function submitInquiry(): array
{
    $requestKey = textValue($_POST, 'request_key');
    [$fields, $errors] = validateInquiry();
    if (!csrfValid() || !preg_match('/^[a-f0-9]{64}$/D', $requestKey)) {
        return [$fields, ['form' => 'The form expired or the upload exceeded the server limit. Try submitting again with a file no larger than 5 MB.']];
    }
    if (textValue($_POST, 'company_website') !== '') {
        return [$fields, ['form' => 'We couldn’t accept this request. Please try again.']];
    }
    if ($errors) {
        return [$fields, $errors];
    }
    try {
        [$attachmentName, $attachment] = validateAttachment($_FILES['attachment'] ?? []);
    } catch (InvalidArgumentException $error) {
        return [$fields, ['attachment' => $error->getMessage()]];
    } catch (Throwable $error) {
        reportError($error);
        return [$fields, ['attachment' => 'We couldn’t read the attachment. Try selecting it again.']];
    }

    try {
        $db = db();
        $existing = $db->prepare('SELECT id FROM inquiries WHERE request_key = ?');
        $existing->execute([$requestKey]);
        $id = (int) $existing->fetchColumn();
        if (!$id) {
            if (!allowRequest($db, 'inquiry', 10, 600)) {
                http_response_code(429);
                return [$fields, ['form' => 'Too many requests. Wait a few minutes and try again.']];
            }
            $query = $db->prepare('INSERT INTO inquiries
                (request_key, full_name, email, phone, company, service, budget, requirements, attachment_name, attachment)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)');
            $params = [$requestKey, ...array_values($fields), $attachmentName];
            foreach ($params as $index => $value) {
                $query->bindValue($index + 1, $value, $value === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            }
            $query->bindValue(10, $attachment, $attachment === null ? PDO::PARAM_NULL : PDO::PARAM_LOB);
            $query->execute();
            $id = (int) $db->lastInsertId();
        }
    } catch (PDOException $error) {
        reportError($error);
        http_response_code(503);
        return [$fields, ['form' => 'We couldn’t save your inquiry right now. Please try again shortly.']];
    }

    try {
        notifyInquiry($db, $id);
    } catch (Throwable $error) {
        reportError($error);
    }
    flash('inquiry_success', 'Thank you. Your inquiry was submitted successfully. Your reference number is #' . $id . '.');
    redirect(pageUrl('contact') . '#inquiry');
}
