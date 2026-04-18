<?php

use Botble\Base\Forms\FieldOptions\CheckboxFieldOption;
use Botble\Base\Forms\FieldOptions\TextareaFieldOption;
use Botble\Base\Forms\Fields\OnOffCheckboxField;
use Botble\Base\Forms\Fields\TextareaField;
use Botble\Widget\AbstractWidget;
use Botble\Widget\Forms\WidgetForm;

class FooterBottomWidget extends AbstractWidget
{
    public function __construct()
    {
        parent::__construct([
            'name' => __('Footer Bottom'),
            'description' => __('Widget display footer bottom section with copyright, social links and developer text'),
            'show_copyright' => true,
            'show_social_links' => true,
            'show_developer_text' => true,
            'developer_text' => null,
        ]);
    }

    protected function settingForm(): WidgetForm|string|null
    {
        return WidgetForm::createFromArray($this->getConfig())
            ->add(
                'show_copyright',
                OnOffCheckboxField::class,
                CheckboxFieldOption::make()
                    ->label(__('Show copyright'))
                    ->helperText(__('Toggle to display or hide the copyright text.'))
            )
            ->add(
                'show_social_links',
                OnOffCheckboxField::class,
                CheckboxFieldOption::make()
                    ->label(__('Show social links'))
                    ->helperText(__('Toggle to display or hide social media links.'))
            )
            ->add(
                'show_developer_text',
                OnOffCheckboxField::class,
                CheckboxFieldOption::make()
                    ->label(__('Show developer text'))
                    ->helperText(__('Toggle to display or hide the developer text.'))
            )
            ->add(
                'developer_text',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->collapsible('show_developer_text', 1, $this->getConfig('show_developer_text') ?? true)
                    ->label(__('Developer text'))
                    ->helperText(__('Leave empty to use theme option value.'))
            );
    }
}
