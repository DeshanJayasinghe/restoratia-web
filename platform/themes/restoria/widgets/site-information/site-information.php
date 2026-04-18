<?php

use Botble\Base\Forms\FieldOptions\CheckboxFieldOption;
use Botble\Base\Forms\FieldOptions\MediaImageFieldOption;
use Botble\Base\Forms\FieldOptions\NumberFieldOption;
use Botble\Base\Forms\FieldOptions\TextareaFieldOption;
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\Fields\MediaImageField;
use Botble\Base\Forms\Fields\NumberField;
use Botble\Base\Forms\Fields\OnOffCheckboxField;
use Botble\Base\Forms\Fields\TextareaField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Widget\AbstractWidget;
use Botble\Widget\Forms\WidgetForm;

class SiteInformationWidget extends AbstractWidget
{
    public function __construct()
    {
        parent::__construct([
            'name' => __('Site information'),
            'description' => __('Widget display site information'),
            'show_logo' => true,
            'logo_height' => 35,
            'about' => null,
            'show_social_links' => true,
            'logo' => null,
            'show_contact_info' => true,
            'contact_title' => null,
            'address' => null,
            'opening_hours' => null,
            'email' => null,
            'phone' => null,
            'booking_text' => null,
            'show_newsletter' => true,
            'newsletter_title' => null,
            'newsletter_description' => null,
            'show_footer_image_1' => true,
            'footer_image_1' => null,
            'show_footer_image_2' => true,
            'footer_image_2' => null,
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
                    ->helperText(__('Toggle to display or hide the logo on your site.'))
            )
            ->add(
                'logo',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->collapsible('show_logo', 1, $this->getConfig('show_logo') ?? true)
                    ->label(__('Logo'))
                    ->helperText(__('Leave empty to use the default logo.'))
            )
            ->add(
                'logo_height',
                NumberField::class,
                NumberFieldOption::make()
                    ->label(__('Logo height (default: 35px)'))
                    ->defaultValue(35)
            )
            ->add(
                'show_contact_info',
                OnOffCheckboxField::class,
                CheckboxFieldOption::make()
                    ->label(__('Show contact information'))
                    ->helperText(__('Toggle to display or hide contact information section.'))
            )
            ->add(
                'contact_title',
                TextField::class,
                TextFieldOption::make()
                    ->collapsible('show_contact_info', 1, $this->getConfig('show_contact_info') ?? true)
                    ->label(__('Contact section title'))
                    ->placeholder(__('Visit Us'))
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
                'opening_hours',
                TextField::class,
                TextFieldOption::make()
                    ->collapsible('show_contact_info', 1, $this->getConfig('show_contact_info') ?? true)
                    ->label(__('Opening hours'))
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
                'phone',
                TextField::class,
                TextFieldOption::make()
                    ->collapsible('show_contact_info', 1, $this->getConfig('show_contact_info') ?? true)
                    ->label(__('Phone'))
                    ->helperText(__('Leave empty to use theme option value.'))
            )
            ->add(
                'booking_text',
                TextField::class,
                TextFieldOption::make()
                    ->collapsible('show_contact_info', 1, $this->getConfig('show_contact_info') ?? true)
                    ->label(__('Booking text'))
                    ->placeholder(__('Booking Request'))
                    ->helperText(__('Text to display before phone number.'))
            )
            ->add(
                'show_newsletter',
                OnOffCheckboxField::class,
                CheckboxFieldOption::make()
                    ->label(__('Show newsletter'))
                    ->helperText(__('Toggle to display or hide newsletter subscription form.'))
            )
            ->add(
                'newsletter_title',
                TextField::class,
                TextFieldOption::make()
                    ->collapsible('show_newsletter', 1, $this->getConfig('show_newsletter') ?? true)
                    ->label(__('Newsletter title'))
                    ->placeholder(__('Our Newsletter'))
                    ->helperText(__('Leave empty to use default title.'))
            )
            ->add(
                'newsletter_description',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->collapsible('show_newsletter', 1, $this->getConfig('show_newsletter') ?? true)
                    ->label(__('Newsletter description'))
                    ->placeholder(__('Subscribe us & Get 25% Off. Get latest updates.'))
                    ->helperText(__('Leave empty to use default description.'))
            )
            ->add(
                'show_footer_image_1',
                OnOffCheckboxField::class,
                CheckboxFieldOption::make()
                    ->label(__('Show footer image 1'))
                    ->helperText(__('Toggle to display or hide the first footer image.'))
            )
            ->add(
                'footer_image_1',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->collapsible('show_footer_image_1', 1, $this->getConfig('show_footer_image_1') ?? true)
                    ->label(__('Footer image 1'))
                    ->helperText(__('Leave empty to use theme option value.'))
            )
            ->add(
                'show_footer_image_2',
                OnOffCheckboxField::class,
                CheckboxFieldOption::make()
                    ->label(__('Show footer image 2'))
                    ->helperText(__('Toggle to display or hide the second footer image.'))
            )
            ->add(
                'footer_image_2',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->collapsible('show_footer_image_2', 1, $this->getConfig('show_footer_image_2') ?? true)
                    ->label(__('Footer image 2'))
                    ->helperText(__('Leave empty to use theme option value.'))
            );
    }
}
