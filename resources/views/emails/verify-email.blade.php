@include('emails.layout', [
    'title' => __('email.verify_email_subject'),
    'messageLine' => __('email.verify_email_message'),
    'buttonText' => __('email.verify_email_button'),
    'url' => $url,
    'user' => $user,
])