<?php

namespace Drupal\solana_contracts\Form;

use Drupal\Core\Entity\ContentEntityForm;
use Drupal\Core\Form\FormStateInterface;

/**
 * Form controller for Solana Account edit forms.
 *
 * @ingroup solana_contracts
 */
class SolanaAccountForm extends ContentEntityForm {

  /**
   * {@inheritdoc}
   */
  public function save(array $form, FormStateInterface $form_state) {
    $entity = $this->entity;
    $status = parent::save($form, $form_state);

    switch ($status) {
      case SAVED_NEW:
        \Drupal::messenger()->addMessage($this->t('Created the %label Solana Account.', [
          '%label' => $entity->label(),
        ]));
        break;

      default:
        \Drupal::messenger()->addMessage($this->t('Saved the %label Solana Account.', [
          '%label' => $entity->label(),
        ]));
    }
    if ($entity->access('view')) {
      $form_state->setRedirect('entity.solana_account.canonical', ['solana_account' => $entity->id()]);
    }
    else {
      $form_state->setRedirect('<front>');
    }
    return $status;
  }

}
