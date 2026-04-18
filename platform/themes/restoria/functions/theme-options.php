
<?php

use Botble\Theme\Events\RenderingThemeOptionSettings;

app('events')->listen(RenderingThemeOptionSettings::class, function (): void {
    theme_option()
        ->setSection([
            'title' => __('Header'),
            'desc' => __('Header settings'),
            'id' => 'opt-text-subsection-header',
            'subsection' => true,
            'icon' => 'ti ti-layout-navbar',
        ])
        ->setField([
            'id' => 'show_header_top',
            'section_id' => 'opt-text-subsection-header',
            'type' => 'customSelect',
            'label' => __('Show Header Top'),
            'attributes' => [
                'name' => 'show_header_top',
                'list' => [
                    'yes' => __('Yes'),
                    'no' => __('No'),
                ],
                'value' => 'yes',
            ],
        ])
        ->setField([
            'id' => 'show_book_table_button',
            'section_id' => 'opt-text-subsection-header',
            'type' => 'customSelect',
            'label' => __('Show Book Table Button'),
            'attributes' => [
                'name' => 'show_book_table_button',
                'list' => [
                    'yes' => __('Yes'),
                    'no' => __('No'),
                ],
                'value' => 'yes',
            ],
        ])
        ->setField([
            'id' => 'header_background_color',
            'section_id' => 'opt-text-subsection-header',
            'type' => 'customColor',
            'label' => __('Header background color'),
            'attributes' => [
                'name' => 'header_background_color',
                'value' => 'transparent',
            ],
        ])
        ->setField([
            'id' => 'header_text_color',
            'section_id' => 'opt-text-subsection-header',
            'type' => 'customColor',
            'label' => __('Header text color'),
            'attributes' => [
                'name' => 'header_text_color',
                'value' => '#ffffff',
            ],
        ])
        ->setField([
            'id' => 'menu_background_color',
            'section_id' => 'opt-text-subsection-header',
            'type' => 'customColor',
            'label' => __('Menu background color'),
            'attributes' => [
                'name' => 'menu_background_color',
                'value' => '#ffffff',
            ],
        ])
        ->setField([
            'id' => 'menu_text_color',
            'section_id' => 'opt-text-subsection-header',
            'type' => 'customColor',
            'label' => __('Menu text color'),
            'attributes' => [
                'name' => 'menu_text_color',
                'value' => '#ffffff',
            ],
        ])
        ->setField([
            'id' => 'menu_hover_color',
            'section_id' => 'opt-text-subsection-header',
            'type' => 'customColor',
            'label' => __('Menu hover color'),
            'attributes' => [
                'name' => 'menu_hover_color',
                'value' => '#c19d56',
            ],
        ])
        ->setSection([
            'title' => __('Footer'),
            'desc' => __('Footer settings'),
            'id' => 'opt-text-subsection-footer',
            'subsection' => true,
            'icon' => 'ti ti-layout-bottombar',
        ])
        ->setField([
            'id' => 'footer_background_color',
            'section_id' => 'opt-text-subsection-footer',
            'type' => 'customColor',
            'label' => __('Footer background color'),
            'attributes' => [
                'name' => 'footer_background_color',
                'value' => '#1e1e1e',
            ],
        ])
        ->setField([
            'id' => 'footer_text_color',
            'section_id' => 'opt-text-subsection-footer',
            'type' => 'customColor',
            'label' => __('Footer text color'),
            'attributes' => [
                'name' => 'footer_text_color',
                'value' => '#999999',
            ],
        ])
        ->setField([
            'id' => 'footer_link_color',
            'section_id' => 'opt-text-subsection-footer',
            'type' => 'customColor',
            'label' => __('Footer link color'),
            'attributes' => [
                'name' => 'footer_link_color',
                'value' => '#cccccc',
            ],
        ])
        ->setField([
            'id' => 'footer_link_hover_color',
            'section_id' => 'opt-text-subsection-footer',
            'type' => 'customColor',
            'label' => __('Footer link hover color'),
            'attributes' => [
                'name' => 'footer_link_hover_color',
                'value' => '#c19d56',
            ],
        ])
        ->setField([
            'id' => 'footer_text_muted_color',
            'section_id' => 'opt-text-subsection-footer',
            'type' => 'customColor',
            'label' => __('Footer text muted color'),
            'attributes' => [
                'name' => 'footer_text_muted_color',
                'value' => '#c7c7c7',
            ],
        ])
        ->setSection([
            'title' => __('Styles'),
            'desc' => __('Theme color options'),
            'id' => 'opt-text-subsection-style',
            'subsection' => true,
            'icon' => 'ti ti-palette',
        ])
        ->setField([
            'id' => 'primary_color',
            'section_id' => 'opt-text-subsection-style',
            'type' => 'customColor',
            'label' => __('Primary color'),
            'attributes' => [
                'name' => 'primary_color',
                'value' => '#c19d56',
            ],
        ])
        ->setField([
            'id' => 'secondary_color',
            'section_id' => 'opt-text-subsection-style',
            'type' => 'customColor',
            'label' => __('Secondary color'),
            'attributes' => [
                'name' => 'secondary_color',
                'value' => '#1e1e1e',
            ],
        ])
        ->setField([
            'id' => 'accent_color',
            'section_id' => 'opt-text-subsection-style',
            'type' => 'customColor',
            'label' => __('Accent color'),
            'attributes' => [
                'name' => 'accent_color',
                'value' => '#c8a565',
            ],
        ])
        ->setField([
            'id' => 'heading_color',
            'section_id' => 'opt-text-subsection-style',
            'type' => 'customColor',
            'label' => __('Heading color'),
            'attributes' => [
                'name' => 'heading_color',
                'value' => '#222222',
            ],
        ])
        ->setField([
            'id' => 'text_color',
            'section_id' => 'opt-text-subsection-style',
            'type' => 'customColor',
            'label' => __('Text color'),
            'attributes' => [
                'name' => 'text_color',
                'value' => '#666666',
            ],
        ])
        ->setField([
            'id' => 'link_color',
            'section_id' => 'opt-text-subsection-style',
            'type' => 'customColor',
            'label' => __('Link color'),
            'attributes' => [
                'name' => 'link_color',
                'value' => '#c19d56',
            ],
        ])
        ->setField([
            'id' => 'link_hover_color',
            'section_id' => 'opt-text-subsection-style',
            'type' => 'customColor',
            'label' => __('Link hover color'),
            'attributes' => [
                'name' => 'link_hover_color',
                'value' => '#a88548',
            ],
        ])
        ->setField([
            'id' => 'button_background_color',
            'section_id' => 'opt-text-subsection-style',
            'type' => 'customColor',
            'label' => __('Button background color'),
            'attributes' => [
                'name' => 'button_background_color',
                'value' => '#c19d56',
            ],
        ])
        ->setField([
            'id' => 'button_text_color',
            'section_id' => 'opt-text-subsection-style',
            'type' => 'customColor',
            'label' => __('Button text color'),
            'attributes' => [
                'name' => 'button_text_color',
                'value' => '#ffffff',
            ],
        ])
        ->setField([
            'id' => 'button_hover_background_color',
            'section_id' => 'opt-text-subsection-style',
            'type' => 'customColor',
            'label' => __('Button hover background color'),
            'attributes' => [
                'name' => 'button_hover_background_color',
                'value' => '#222222',
            ],
        ])
        ->setField([
            'id' => 'button_hover_text_color',
            'section_id' => 'opt-text-subsection-style',
            'type' => 'customColor',
            'label' => __('Button hover text color'),
            'attributes' => [
                'name' => 'button_hover_text_color',
                'value' => '#ffffff',
            ],
        ])
        ->setField([
            'id' => 'border_color',
            'section_id' => 'opt-text-subsection-style',
            'type' => 'customColor',
            'label' => __('Border color'),
            'attributes' => [
                'name' => 'border_color',
                'value' => '#e8e8e8',
            ],
        ])
        ->setField([
            'id' => 'breadcrumb_background_image',
            'section_id' => 'opt-text-subsection-breadcrumb',
            'type' => 'mediaImage',
            'label' => __('Breadcrumb background image'),
            'attributes' => [
                'name' => 'breadcrumb_background_image',
                'value' => null,
            ],
        ])
        ->setField([
            'id' => 'site_title',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'text',
            'label' => __('Site Title'),
            'attributes' => [
                'name' => 'site_title',
                'value' => 'Restoria',
                'options' => [
                    'class' => 'form-control',
                    'placeholder' => __('Enter site title'),
                ],
            ],
            'priority' => 10,
        ])
        ->setField([
            'id' => 'restaurant_address',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'textarea',
            'label' => __('Restaurant Address'),
            'attributes' => [
                'name' => 'restaurant_address',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'rows' => 2,
                    'placeholder' => __('Enter restaurant address'),
                ],
            ],
            'priority' => 80,
        ])
        ->setField([
            'id' => 'email',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'text',
            'label' => __('Email Address'),
            'attributes' => [
                'name' => 'email',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'placeholder' => __('Enter email address'),
                ],
            ],
            'priority' => 120,
        ])
        ->setField([
            'id' => 'opening_hours',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'text',
            'label' => __('Opening Hours'),
            'attributes' => [
                'name' => 'opening_hours',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'placeholder' => __('Daily : 8.00 am to 10.00 pm'),
                ],
            ],
            'priority' => 130,
        ])
        ->setField([
            'id' => 'booking_phone',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'text',
            'label' => __('Booking Phone'),
            'attributes' => [
                'name' => 'booking_phone',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'placeholder' => __('Enter booking phone number'),
                ],
            ],
            'priority' => 110,
        ])
        ->setField([
            'id' => 'book_table_url',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'text',
            'label' => __('Book Table URL'),
            'attributes' => [
                'name' => 'book_table_url',
                'value' => '/reservation',
                'options' => [
                    'class' => 'form-control',
                    'placeholder' => __('/reservation'),
                ],
            ],
            'priority' => 140,
        ])
        ->setField([
            'id' => '404_image',
            'section_id' => 'opt-text-subsection-pages',
            'type' => 'mediaImage',
            'label' => __('404 Page Image'),
            'attributes' => [
                'name' => '404_image',
                'value' => null,
            ],
        ])
        ->setField([
            'id' => 'back_to_top_enabled',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'onOff',
            'label' => __('Enable Back to Top Button'),
            'attributes' => [
                'name' => 'back_to_top_enabled',
                'value' => true,
            ],
            'priority' => 200,
        ])
        ->setField([
            'id' => 'hotline',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'text',
            'label' => __('Hotline'),
            'attributes' => [
                'name' => 'hotline',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'placeholder' => __('Enter hotline number'),
                ],
            ],
            'priority' => 105,
        ])
        ->setField([
            'id' => 'preloader_text',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'text',
            'label' => __('Preloader Text'),
            'attributes' => [
                'name' => 'preloader_text',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'placeholder' => __('Leave empty to use site title'),
                    'data-counter' => 8,
                ],
            ],
            'helper' => __('Maximum 8 characters. Leave empty to use site title.'),
            'priority' => 46,
        ])
        ->setField([
            'id' => 'preloader_split_text',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'onOff',
            'label' => __('Enable Preloader Split Text Animation'),
            'attributes' => [
                'name' => 'preloader_split_text',
                'value' => true,
            ],
            'helper' => __('Enable/disable letter-by-letter animation for preloader text.'),
            'priority' => 47,
        ])
    ;
});
