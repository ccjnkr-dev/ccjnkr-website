<?php
declare(strict_types=1);

const INQUIRY_FIELDS = [
    'full_name' => ['Full Name', 120],
    'email' => ['Email Address', 254],
    'phone' => ['Phone Number', 40],
    'facebook_url' => ['Facebook Profile Link', 500],
    'service' => ['Service', 40],
    'requirements' => ['Request Description', 6000],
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
        $errors['phone'] = 'Enter a valid phone number.';
    }
    if ($fields['service'] !== '' && !isset(INQUIRY_SERVICES[$fields['service']])) {
        $errors['service'] = 'Choose one of the services listed.';
    }
    if ($fields['facebook_url'] !== '' && !isset($errors['facebook_url']) && !facebookProfileUrl($fields['facebook_url'])) {
        $errors['facebook_url'] = 'Enter an HTTPS link to your Facebook profile.';
    }
    return [$fields, $errors];
}

function submitInquiry(): array
{
    $requestKey = textValue($_POST, 'request_key');
    [$fields, $errors] = validateInquiry();
    if (!csrfValid() || !preg_match('/^[a-f0-9]{64}$/D', $requestKey)) {
        return [$fields, ['form' => 'The form expired. Reload the page and try again.']];
    }
    if (textValue($_POST, 'company_website') !== '') {
        return [$fields, ['form' => 'We couldn’t accept this request. Please try again.']];
    }
    if ($errors) {
        return [$fields, $errors];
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
                (request_key, full_name, email, phone, facebook_url, service, requirements)
                VALUES (?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)');
            $query->execute([
                $requestKey, $fields['full_name'], $fields['email'], $fields['phone'],
                $fields['facebook_url'] !== '' ? $fields['facebook_url'] : null,
                $fields['service'], $fields['requirements'],
            ]);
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
    flash('inquiry_success', 'Thank you. We received your inquiry. Your reference number is #' . $id . '.');
    redirect(pageUrl('contact') . '#inquiry');
}
