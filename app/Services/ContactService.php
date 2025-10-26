<?php

namespace App\Services;

use App\Models\Contact;

class ContactService
{
    /**
     * Handles creating a new contact message.
     *
     * @param array $data
     * @return array ['success' => bool, 'message' => string]
     */
    public function createContact(array $data): array
    {
        // Basic validation
        $required = ['first_name', 'last_name', 'email', 'message'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['success' => false, 'message' => ucfirst($field) . ' is required.'];
            }
        }

        $contact = new Contact();
        $contact->first_name = $data['first_name'];
        $contact->last_name = $data['last_name'];
        $contact->email = $data['email'];
        $contact->inquiry_type = $data['inquiry_type'] ?? 'General';
        $contact->message = $data['message'];

        if ($contact->save()) {
            return ['success' => true, 'message' => 'Your message has been sent successfully!'];
        }

        return ['success' => false, 'message' => 'Failed to send message. Please try again.'];
    }
}
