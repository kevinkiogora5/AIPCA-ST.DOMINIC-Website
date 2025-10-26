<?php

namespace App\Services;

use App\Models\Prayers;
use App\Models\PrayerComments;
use DateTime;

class PrayerCommentsService
{
    /**
     * Add a comment to a prayer
     */
    public function addComment(int $prayerId, string $commentText, ?string $commenterName = null, ?string $churchName = null): array
    {
        // Assume Prayers model exists and has a findOne method
        // For demonstration, let's assume 'Prayers' is available globally or mocked
        // Find the prayer to ensure it exists and to update the comments count
        $prayer = Prayers::findOne(['id' => $prayerId]);
        if (!$prayer) {
            // Updated to use 'message' key for consistency with controller
            return ['success' => false, 'message' => 'Prayer not found.'];
        }

        $comment = new PrayerComments();
        $comment->prayer_id = $prayerId;
        $comment->comment = trim($commentText);
        $comment->commenter_name = $commenterName ?: 'Anonymous';
        $comment->church_name = $churchName ?: null;
        // Setting created_at explicitly, although the model also handles empty string check
        $comment->created_at = (new DateTime())->format('Y-m-d H:i:s'); 

        if (empty($comment->comment)) {
            // Updated to use 'message' key for consistency with controller
            return ['success' => false, 'message' => 'Comment cannot be empty.'];
        }

        $comment->save();

        // Increment total comments count (assuming the Prayers model has a 'comments' property)
        // Check if the property exists before attempting to increment/save
        if (isset($prayer->comments)) {
            $prayer->comments += 1;
            $prayer->save();
        }

        return [
            'success' => true,
            'comment' => [
                'user_name' => $comment->commenter_name, // Changed to match client-side expectation
                'church_name' => $comment->church_name,
                'comment' => $comment->comment
            ]
        ];
    }

    /**
     * Get all comments for a given prayer (latest first)
     */
    public function getComments(int $prayerId): array
    {
        // Assuming PrayerComments::findAll supports finding by criteria and ordering by created_at DESC implicitly
        return PrayerComments::findAll(['prayer_id' => $prayerId]);
    }
}
