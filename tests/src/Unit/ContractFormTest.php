<?php

namespace Drupal\solana_contracts\Tests\Unit;

use Drupal\Core\Form\FormState;
use Drupal\Tests\UnitTestCase;
use Drupal\solana_contracts\Entity\Contract;
use Drupal\solana_contracts\Form\ContractForm;

/**
 * Tests creation through the contract entity form.
 *
 * @group solana_contracts
 */
class ContractFormTest extends UnitTestCase {

  /**
   * Verifies that submitting a new contract saves it and redirects to it.
   */
  public function testSaveNewContract(): void {
    $contract = $this->createMock(Contract::class);
    $saved = FALSE;
    $contract->expects($this->once())
      ->method('save')
      ->willReturnCallback(static function () use (&$saved) {
        $saved = TRUE;
      });
    $contract->method('id')->willReturnCallback(static function () use (&$saved) {
      return $saved ? 42 : NULL;
    });

    $form = new ContractForm();
    $form->setEntity($contract);
    $form_state = new FormState();
    $form->save([], $form_state);

    $redirect = $form_state->getRedirect();
    $this->assertSame('entity.contract.canonical', $redirect->getRouteName());
    $this->assertSame(['contract' => 42], $redirect->getRouteParameters());
  }

}
