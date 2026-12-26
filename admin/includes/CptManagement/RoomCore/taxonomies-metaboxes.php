<?php
 if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 
// Control core classes for avoid errors
if( class_exists( 'ZAMHB' ) ) {
    // Set a unique slug-like ID
    $zamhb_prefix = 'zamhb_accomodation_taxonomy_metaboxes';

    // Create taxonomy options
    ZAMHB::createTaxonomyOptions( $zamhb_prefix, array(
        'taxonomy'  => 'zamhb_category',
        'data_type' => 'unserialize ', // The type of the database save options. `serialize` or `unserialize`
    ) 
    );

    // Create a section
    ZAMHB::createSection( $zamhb_prefix, array(
            'fields' => array(
                array(
                    'id'      => 'thumbnail',
                    'type'    => 'media',
                    'title'   => 'Thumbnail',
                    'library' => 'image',
                    'placeholder' => '',
                ),
            )
        ) 
    );
}
