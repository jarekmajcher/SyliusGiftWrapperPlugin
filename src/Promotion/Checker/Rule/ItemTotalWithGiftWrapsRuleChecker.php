<?php

declare(strict_types=1);

namespace JarekMajcher\SyliusGiftWrapperPlugin\Promotion\Checker\Rule;

use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Component\Promotion\Checker\Rule\RuleCheckerInterface;
use Sylius\Component\Promotion\Exception\UnsupportedTypeException;
use Sylius\Component\Promotion\Model\PromotionSubjectInterface;

/**
 * Analogous to Sylius' ItemTotalRuleChecker ("item_total"), but the compared
 * total also includes the cost of gift wraps added to the order.
 */
final class ItemTotalWithGiftWrapsRuleChecker implements RuleCheckerInterface
{
    public const TYPE = 'item_total_with_gift_wraps';

    /**
     * @throws UnsupportedTypeException
     */
    public function isEligible(PromotionSubjectInterface $subject, array $configuration): bool
    {
        if (!$subject instanceof OrderInterface) {
            throw new UnsupportedTypeException($subject, OrderInterface::class);
        }

        $channelCode = $subject->getChannel()?->getCode();
        if (null === $channelCode || !isset($configuration[$channelCode]['amount'])) {
            return false;
        }

        return $this->getTotal($subject) >= $configuration[$channelCode]['amount'];
    }

    private function getTotal(OrderInterface $order): int
    {
        $total = $order->getPromotionSubjectTotal();

        if (method_exists($order, 'getGiftWrapsTotal')) {
            $total += (int) $order->getGiftWrapsTotal();
        }

        return $total;
    }
}
