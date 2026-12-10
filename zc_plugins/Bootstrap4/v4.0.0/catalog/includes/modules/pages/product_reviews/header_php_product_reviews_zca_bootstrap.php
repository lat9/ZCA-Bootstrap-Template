<?php
// -----
// product_reviews: Slight modification of the formatting of the 'products_model' and use of the template-specific
// splitPageResults formatting, if the ZCA Bootstrap template is installed and active.
//
// BOOTSTRAP v4.0.0
//
if (function_exists('is_bootstrap_template') && is_bootstrap_template()) {
    if ($review->fields['products_model'] != '') {
        $products_model = $review->fields['products_model'];
    } else {
        $products_model = '';
    }

    $reviews_split = new zca_splitPageResults($reviews_query_raw, $tplSetting->MAX_DISPLAY_NEW_REVIEWS);
    $reviews = $db->Execute($reviews_split->sql_query);
    $reviewsArray = [];
    foreach ($reviews as $next_review) {
        $reviewsArray[] = [
            'id' => $next_review['reviews_id'],
            'customersName' => $next_review['customers_name'],
            'dateAdded' => $next_review['date_added'],
            'reviewsText' => $next_review['reviews_text'],
            'reviewsTitle' => $next_review['reviews_title'],
            'reviewsRating' => $next_review['reviews_rating']
        ];
    }
}
