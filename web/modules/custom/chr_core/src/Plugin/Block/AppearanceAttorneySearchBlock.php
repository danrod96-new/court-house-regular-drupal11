<?php

namespace Drupal\chr_core\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Provides the "Appearance Attorney Search" intro block.
 */
#[Block(
  id: 'appearance_attorney_search',
  admin_label: new TranslatableMarkup('Appearance Attorney Search Intro'),
)]
class AppearanceAttorneySearchBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    return [
      'title' => [
        '#type' => 'html_tag',
        '#tag' => 'h1',
        '#value' => $this->t('Search for an Appearance Attorney'),
      ],
      'description' => [
        '#type' => 'html_tag',
        '#tag' => 'p',
        '#value' => $this->t('This search will return registered Appearance Attorneys.'),
      ],
    ];
  }

}