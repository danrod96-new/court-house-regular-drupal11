<?php

namespace Drupal\chr_core\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Provides the "Receive Assignment Subscribers Search" intro block.
 */
#[Block(
  id: 'receive_assignment_subscribers_search',
  admin_label: new TranslatableMarkup('Receive Assignment Subscribers Search Intro'),
)]
class ReceiveAssignmentSubscribersSearchBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    return [
      'title' => [
        '#type' => 'html_tag',
        '#tag' => 'h1',
        '#value' => $this->t('Search for all Receive Assignment Subscribers'),
      ],
      'description' => [
        '#type' => 'html_tag',
        '#tag' => 'p',
        '#value' => $this->t('Choose Jurisdiction and Court'),
      ],
    ];
  }

}