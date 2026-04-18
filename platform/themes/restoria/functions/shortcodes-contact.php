<?php

use Botble\Base\Forms\FieldOptions\MediaImageFieldOption;
use Botble\Base\Forms\FieldOptions\TextareaFieldOption;
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\Fields\MediaImageField;
use Botble\Base\Forms\Fields\TextareaField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Shortcode\Compilers\Shortcode as ShortcodeCompiler;
use Botble\Shortcode\Facades\Shortcode;
use Botble\Theme\Facades\Theme;
use Theme\Restoria\Forms\ShortcodeForm;

app()->booted(function (): void {
    if (! is_plugin_active('contact')) {
        return;
    }

    Shortcode::register(
        'contact-section',
        __('Contact Section'),
        __('Display contact information with contact form'),
        function (ShortcodeCompiler $shortcode) {
            return Theme::partial('shortcodes.contact-section.index', compact('shortcode'));
        }
    );

    Shortcode::setAdminConfig('contact-section', function (array $attributes) {
        return ShortcodeForm::createFromArray($attributes)
            ->withLazyLoading()
            ->add(
                'title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title'))
                    ->defaultValue('Message us')
            )
            ->add(
                'subtitle',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Subtitle'))
                    ->defaultValue('Write to us')
            )
            ->add(
                'description',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Description'))
                    ->defaultValue('Contact us - we aim to reply within 24 hours and are happy to help!')
                    ->rows(2)
            )
            ->add(
                'contact_image',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Contact Image'))
            )
            ->add(
                'visit_title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Visit Us Title'))
                    ->defaultValue('visit us')
            )
            ->add(
                'address',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Address'))
                    ->placeholder(__('Restaurant Address'))
                    ->helperText(__('Leave empty to use theme option address'))
                    ->rows(2)
            )
            ->add(
                'lunch_time',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Lunch Time'))
                    ->placeholder('10.00 am – 3:30 pm')
            )
            ->add(
                'dinner_time',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Dinner Time'))
                    ->placeholder('08.00 pm – 10:30 pm')
            )
            ->add(
                'booking_phone',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Booking Phone'))
                    ->placeholder('+85-123-456789')
                    ->helperText(__('Leave empty to use theme option phone'))
            )
            ->add(
                'email',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Email'))
                    ->placeholder('booking@gmail.com')
                    ->helperText(__('Leave empty to use theme option email'))
            );
    });
});
