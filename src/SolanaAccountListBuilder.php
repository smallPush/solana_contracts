<?php

namespace Drupal\solana_contracts;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;
use Drupal\Core\Cache\Cache;

/**
 * Defines a class to build a listing of Solana Account entities.
 *
 * @ingroup solana_contracts
 */
class SolanaAccountListBuilder extends EntityListBuilder {

  /**
   * {@inheritdoc}
   */
  protected function getEntityIds() {
    $account = \Drupal::currentUser();
    if ($account->hasPermission('administer solana_account entities')) {
      return parent::getEntityIds();
    }

    $query = $this->getStorage()->getQuery()
      ->accessCheck(TRUE)
      ->condition('user_id', $account->id())
      ->sort($this->entityType->getKey('id'));

    if ($this->limit) {
      $query->pager($this->limit);
    }
    return $query->execute();
  }

  /**
   * {@inheritdoc}
   */
  public function render() {
    $build = parent::render();
    $build['table']['#cache']['contexts'] = Cache::mergeContexts(
      $build['table']['#cache']['contexts'] ?? [],
      ['user', 'user.permissions']
    );
    return $build;
  }

  /**
   * {@inheritdoc}
   */
  public function buildHeader() {
    $header['id'] = $this->t('Solana Account ID');
    $header['address'] = $this->t('Address');
    $header['user'] = $this->t('User');
    return $header + parent::buildHeader();
  }

  /**
   * {@inheritdoc}
   */
  public function buildRow(EntityInterface $entity) {
    /* @var $entity \Drupal\solana_contracts\Entity\SolanaAccount */
    $row['id'] = $entity->id();
    $row['address'] = $entity->toLink();
    $owner = $entity->get('user_id')->entity;
    $row['user'] = $owner ? $owner->getDisplayName() : '';
    return $row + parent::buildRow($entity);
  }

}
