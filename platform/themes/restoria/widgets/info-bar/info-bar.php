<?php

use Botble\Base\Forms\FieldOptions\CheckboxFieldOption;
use Botble\Base\Forms\FieldOptions\MediaImageFieldOption;
use Botble\Base\Forms\FieldOptions\TextareaFieldOption;
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\Fields\MediaImageField;
use Botble\Base\Forms\Fields\OnOffCheckboxField;
use Botble\Base\Forms\Fields\TextareaField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Widget\AbstractWidget;
use Botble\Widget\Forms\WidgetForm;

class InfoBarWidget extends AbstractWidget
{
    public function __construct()
    {
        parent::__construct([
            'name' => __('Info Bar'),
            'description' => __('Widget display info bar with logo, about, contact info and social links'),
            'show_logo' => true,
            'logo' => null,
            'show_about' => true,
            'about_title' => null,
            'about_text' => null,
            'show_contact_info' => true,
            'contact_title' => null,
            'address' => null,
            'phone' => null,
            'email' => null,
            'show_social_links' => true,
        ]);
    }

    protected function settingForm(): WidgetForm|string|null
    {
        return WidgetForm::createFromArray($this->getConfig())
            ->add(
                'show_logo',
                OnOffCheckboxField::class,
                CheckboxFieldOption::make()
                    ->label(__('Show logo'))
                    ->helperText(__('Toggle to display or hide the logo.'))
            )
            ->add(
                'logo',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->collapsible('show_logo', 1, $this->getConfig('show_logo') ?? true)
                    ->label(__('Logo'))
                    ->helperText(__('Leave empty to use theme option logo.'))
            )
            ->add(
                'show_about',
                OnOffCheckboxField::class,
                CheckboxFieldOption::make()
                    ->label(__('Show about section'))
                    ->helperText(__('Toggle to display or hide the about section.'))
            )
            ->add(
                'about_title',
                TextField::class,
                TextFieldOption::make()
                    ->collapsible('show_about', 1, $this->getConfig('show_about') ?? true)
                    ->label(__('About title'))
                    ->placeholder(__('About Us'))
                    ->helperText(__('Leave empty to use default title.'))
            )
            ->add(
                'about_text',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->collapsible('show_about', 1, $this->getConfig('show_about') ?? true)
                    ->label(__('About text'))
                    ->helperText(__('Leave empty to use theme option value.'))
            )
            ->add(
                'show_contact_info',
                OnOffCheckboxField::class,
                CheckboxFieldOption::make()
                    ->label(__('Show contact information'))
                    ->helperText(__('Toggle to display or hide contact information.'))
            )
            ->add(
                'contact_title',
                TextField::class,
                TextFieldOption::make()
                    ->collapsible('show_contact_info', 1, $this->getConfig('show_contact_info') ?? true)
                    ->label(__('Contact title'))
                    ->placeholder(__('Contact Info'))
                    ->helperText(__('Leave empty to use default title.'))
            )
            ->add(
                'address',
                TextField::class,
                TextFieldOption::make()
                    ->collapsible('show_contact_info', 1, $this->getConfig('show_contact_info') ?? true)
                    ->label(__('Address'))
                    ->helperText(__('Leave empty to use theme option value.'))
            )
            ->add(
                'phone',
                TextField::class,
                TextFieldOption::make()
                    ->collapsible('show_contact_info', 1, $this->getConfig('show_contact_info') ?? true)
                    ->label(__('Phone'))
                    ->helperText(__('Leave empty to use theme option value.'))
            )
            ->add(
                'email',
                TextField::class,
                TextFieldOption::make()
                    ->collapsible('show_contact_info', 1, $this->getConfig('show_contact_info') ?? true)
                    ->label(__('Email'))
                    ->helperText(__('Leave empty to use theme option value.'))
            )
            ->add(
                'show_social_links',
                OnOffCheckboxField::class,
                CheckboxFieldOption::make()
                    ->label(__('Show social links'))
                    ->helperText(__('Toggle to display or hide social media links.'))
            );
    }
}
