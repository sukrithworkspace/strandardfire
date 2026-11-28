<?php
/**
 * Contact Us — validated enquiry form stored in MySQL.
 */
require_once __DIR__ . '/includes/config.php';

$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => '', 'subject' => 'General enquiry', 'message' => ''];
$subjects = ['General enquiry', 'Product availability', 'Bulk / dealer enquiry', 'Safety question', 'Feedback'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $old['name']    = trim((string) ($_POST['name'] ?? ''));
    $old['email']   = trim((string) ($_POST['email'] ?? ''));
    $old['phone']   = trim((string) ($_POST['phone'] ?? ''));
    $old['subject'] = (string) ($_POST['subject'] ?? 'General enquiry');
    $old['message'] = trim((string) ($_POST['message'] ?? ''));
    $consent        = isset($_POST['consent']);
    $honeypot       = trim((string) ($_POST['website'] ?? ''));

    // Bot trap: pretend everything went well.
    if ($honeypot !== '') {
        flash('success', 'Thank you. Your message has been received.');
        redirect('contact.php');
    }

    if (mb_strlen($old['name']) < 2) {
        $errors['name'] = 'Please enter your name.';
    } elseif (mb_strlen($old['name']) > 80) {
        $errors['name'] = 'Please keep your name under 80 characters.';
    }

    if ($old['email'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($old['phone'] !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $old['phone'])) {
        $errors['phone'] = 'Please enter a valid phone number.';
    }

    if (!in_array($old['subject'], $subjects, true)) {
        $old['subject'] = 'General enquiry';
    }

    if (mb_strlen($old['message']) < 10) {
        $errors['message'] = 'Please write at least 10 characters.';
    } elseif (mb_strlen($old['message']) > 3000) {
        $errors['message'] = 'Please keep your message under 3000 characters.';
    }

    if (!$consent) {
        $errors['consent'] = 'Please confirm that we may contact you about this enquiry.';
    }

    // Simple spam throttle: one submission per 25 seconds per session.
    $lastSent = (int) ($_SESSION['last_contact_at'] ?? 0);
    if (!$errors && (time() - $lastSent) < 25) {
        $errors['form'] = 'Please wait a few seconds before sending another message.';
    }

    if (!$errors) {
        try {
            $stmt = db()->prepare(
                'INSERT INTO contact_messages (name, email, phone, subject, message, is_read, created_at)
                 VALUES (?, ?, ?, ?, ?, 0, NOW())'
            );
            $stmt->execute([
                $old['name'],
                $old['email'],
                $old['phone'],
                $old['subject'],
                $old['message'],
            ]);

            $_SESSION['last_contact_at'] = time();
            flash('success', 'Thank you, ' . $old['name'] . '. Your enquiry has been received — we will reply soon.');
            redirect('contact.php');
        } catch (Throwable $e) {
            $errors['form'] = 'Sorry, we could not save your message. Please try WhatsApp instead.';
        }
    }
}

$page_title = 'Contact Standard Fireworks — Enquiries & Directions';
$page_description = 'Contact Standard Fireworks at S.S. Trading Company, Mangalam Road, Andipalayam, Tiruppur. Call, email or send a catalogue enquiry.';
$active = 'contact';

$phone = setting('phone', '+91 90000 00000');
$email = setting('email', 'enquiries@standardfireworks.example');
$address = setting('address', 'S.S. Trading Company, Mangalam Road, Andipalayam, Tiruppur, Tamil Nadu 641687');
$hours = setting('hours', 'Mon – Sat: 9:30 AM – 8:30 PM · Sunday: 10:00 AM – 2:00 PM');
$hoursHtml = nl2br(e(preg_replace('/<br\s*\/?>/i', "\n", $hours)), false);
$mapUrl = setting('map_embed', 'https://www.google.com/maps?q=Andipalayam,Tiruppur,Tamil+Nadu&output=embed');
$flashes = get_flashes();

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>">Home</a>
            <span class="sep">/</span>
            <span aria-current="page">Contact</span>
        </nav>
        <p class="eyebrow">Say Hello</p>
        <h1>Let's plan something<br><span class="text-gold">worth watching.</span></h1>
        <p>Questions about an item, a bulk enquiry or just need advice for the evening — we're a message away.</p>
    </div>
</section>

<section class="section" id="contact-form">
    <div class="container">
        <?php if ($flashes): ?>
            <div class="flash-stack">
                <?php foreach ($flashes as $message): ?>
                    <div class="flash flash--<?= e($message['type']) ?>"><?= e($message['message']) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="contact-layout">
            <div class="contact-cards" data-reveal="left">
                <h2 class="sr-only">Contact details</h2>
                <div class="contact-card">
                    <span class="contact-card-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M6.6 10.8a15.5 15.5 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24 11.4 11.4 0 0 0 3.6.58 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .58 3.6 1 1 0 0 1-.25 1z"/></svg></span>
                    <div>
                        <h3>Call or WhatsApp</h3>
                        <a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>"><?= e($phone) ?></a>
                        <small>Call us for bulk and event enquiries.</small>
                    </div>
                </div>

                <div class="contact-card">
                    <span class="contact-card-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 5h18v14H3z" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 6l9 7 9-7" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                    <div>
                        <h3>Email</h3>
                        <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
                        <small>We usually reply within one business day.</small>
                    </div>
                </div>

                <div class="contact-card">
                    <span class="contact-card-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg></span>
                    <div>
                        <h3>Visit the store</h3>
                        <p><?= e($address) ?></p>
                        <small>S.S. Trading Company · ISO 9001 certified</small>
                    </div>
                </div>

                <div class="contact-card">
                    <span class="contact-card-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                    <div>
                        <h3>Opening hours</h3>
                        <p><?= $hoursHtml ?></p>
                        <small>Hours may change during festival season.</small>
                    </div>
                </div>

                <div class="map-frame">
                    <iframe src="<?= e($mapUrl) ?>" title="Map showing Standard Fireworks in Andipalayam, Tiruppur"
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>

            <div class="form-card" data-reveal="right">
                <p class="eyebrow" style="margin-bottom:10px;">Send a Message</p>
                <h2>Catalogue enquiry</h2>
                <p>Fill in the form and we'll get back to you. Prefer WhatsApp? Use the green button below.</p>

                <?php if (!empty($errors['form'])): ?>
                    <div class="form-alert form-alert--error"><?= e($errors['form']) ?></div>
                <?php endif; ?>

                <form method="post" action="<?= url('contact.php') ?>#contact-form" id="contactForm" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-grid">
                        <div class="form-field <?= isset($errors['name']) ? 'has-error' : '' ?>">
                            <label for="name">Your name <span>*</span></label>
                            <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" maxlength="80" required autocomplete="name">
                            <?php if (isset($errors['name'])): ?><span class="error"><?= e($errors['name']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-field <?= isset($errors['email']) ? 'has-error' : '' ?>">
                            <label for="email">Email <span>*</span></label>
                            <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" maxlength="120" required autocomplete="email">
                            <?php if (isset($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-field <?= isset($errors['phone']) ? 'has-error' : '' ?>">
                            <label for="phone">Phone / WhatsApp</label>
                            <input type="tel" id="phone" name="phone" value="<?= e($old['phone']) ?>" maxlength="20" autocomplete="tel" placeholder="+91">
                            <?php if (isset($errors['phone'])): ?><span class="error"><?= e($errors['phone']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-field">
                            <label for="subject">Subject</label>
                            <select id="subject" name="subject">
                                <?php foreach ($subjects as $subject): ?>
                                    <option value="<?= e($subject) ?>" <?= $old['subject'] === $subject ? 'selected' : '' ?>><?= e($subject) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-field form-field--full <?= isset($errors['message']) ? 'has-error' : '' ?>">
                            <label for="message">Your message <span>*</span></label>
                            <textarea id="message" name="message" maxlength="3000" required placeholder="Tell us about the occasion, the items you're interested in, or the question you have…"><?= e($old['message']) ?></textarea>
                            <?php if (isset($errors['message'])): ?><span class="error"><?= e($errors['message']) ?></span><?php endif; ?>
                        </div>

                        <div class="form-field form-field--full">
                            <label style="display:flex;gap:10px;align-items:flex-start;text-transform:none;letter-spacing:0;font-weight:500;font-size:0.84rem;color:var(--muted);">
                                <input type="checkbox" name="consent" value="1" style="width:auto;margin-top:3px;" <?= isset($_POST['consent']) ? 'checked' : '' ?>>
                                <span class="consent-text">I agree to be contacted about this enquiry. My details are only used to respond. <span style="color:var(--red)">*</span></span>
                            </label>
                            <?php if (isset($errors['consent'])): ?><span class="error"><?= e($errors['consent']) ?></span><?php endif; ?>
                        </div>

                        <div class="hp-field" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-gold btn-lg" type="submit">Send Enquiry</button>
                        <a class="btn btn-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">WhatsApp Instead</a>
                    </div>
                    <p class="form-note" style="margin-top:14px;">We never share your details. This site does not process payments or orders.</p>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
