<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Config\Services;

class ContactController extends BaseController
{
    public function send()
    {
        // We only want to handle AJAX requests.
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403, 'Forbidden');
        }

        // Server-side validation rules
        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email',
            'phone'    => 'required|min_length[10]|max_length[15]',
            'comments' => 'required|min_length[10]',
        ];

        if (! $this->validate($rules)) {
            // Return validation errors if they exist
            return $this->response->setJSON(['success' => false, 'message' => 'Validation failed.', 'errors' => $this->validator->getErrors()]);
        }

        // Get validated data
        $name      = $this->request->getPost('name');
        $emailFrom = $this->request->getPost('email');
        $phone     = $this->request->getPost('phone');
        $comments  = $this->request->getPost('comments');
        
        // Get the recipient email from the .env file
        $emailTo = env('email.recipient');
        if (empty($emailTo)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Email recipient is not configured on the server.']);
        }

        $email = Services::email();

        $email->setTo($emailTo);
        $email->setFrom($email->fromEmail, $email->fromName);
        $email->setReplyTo($emailFrom, $name);
        $email->setSubject('New Contact Form Submission from ' . $name);

        // Create a user-friendly HTML message body
        $message = view('emails/contact-template', [
            'name'      => $name,
            'emailFrom' => $emailFrom,
            'phone'     => $phone,
            'comments'  => $comments,
        ]);

        $email->setMessage($message);

        if ($email->send()) {
            return $this->response->setJSON(['success' => true, 'message' => 'Your message has been sent successfully!']);
        }
        
        // Optional: Log the error if sending fails
        // log_message('error', $email->printDebugger(['headers']));
        return $this->response->setJSON(['success' => false, 'message' => 'Sorry, we were unable to send your message. Please try again later.']);
    }
}