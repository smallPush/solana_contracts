<?php

namespace Drupal\solana_contracts;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Entity\EntityAccessControlHandler;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Field\FieldDefinitionInterface;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Session\AccountInterface;

/**
 * Controls access to Solana account entities.
 */
class SolanaAccountAccessControlHandler extends EntityAccessControlHandler {

  /**
   * {@inheritdoc}
   */
  protected function checkAccess(EntityInterface $entity, $operation, AccountInterface $account) {
    $admin = parent::checkAccess($entity, $operation, $account);
    if ($operation !== 'view') {
      return $admin;
    }

    $owner = AccessResult::allowedIf((string) $entity->get('user_id')->target_id === (string) $account->id())
      ->cachePerUser()
      ->addCacheableDependency($entity);

    return $admin->orIf($owner->andIf(AccessResult::allowedIfHasPermission($account, 'view own solana_account entities')));
  }

  /**
   * {@inheritdoc}
   */
  protected function checkCreateAccess(AccountInterface $account, array $context, $entity_bundle = NULL) {
    return parent::checkCreateAccess($account, $context, $entity_bundle)
      ->orIf(AccessResult::allowedIfHasPermission($account, 'create solana_account entities'));
  }

  /**
   * {@inheritdoc}
   */
  protected function checkFieldAccess($operation, FieldDefinitionInterface $field_definition, AccountInterface $account, FieldItemListInterface $items = NULL) {
    if ($operation === 'edit' && $field_definition->getName() === 'user_id') {
      return AccessResult::allowedIfHasPermission($account, 'administer solana_account entities');
    }
    return parent::checkFieldAccess($operation, $field_definition, $account, $items);
  }

}
