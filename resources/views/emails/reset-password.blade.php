@include('emails.layout', [
    'title' => __('email.reset_password_subject'),
    'messageLine' => __('email.reset_password_message'),
    'buttonText' => __('email.reset_password_button'),
    'url' => $url,
    'user' => $user,
])