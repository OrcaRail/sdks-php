<?php

declare(strict_types=1);

namespace OrcaRail\Enum;

/**
 * How a payment settles: `settlement.type` on a payment intent and its latest
 * transaction. Every type but Legacy is non-custodial: OrcaRail holds no key.
 */
enum SettlementType: string
{
    /** A receiver contract that pays the merchant, the fee and the commission in fixed shares. */
    case EvmReceiver = 'evm_receiver';
    /** An auto-charge the SubscriptionHub contract pulled and split in the charge transaction. */
    case EvmHub = 'evm_hub';
    /** An address derived from the merchant's own extended public key. */
    case BtcXpub = 'btc_xpub';
    /** The merchant's own Solana address, paid in one transaction with the fee. */
    case SolanaDirect = 'solana_direct';
    /**
     * @deprecated Only payments made before custody was retired carry it; new
     * payments never do. Removed in the next major version.
     */
    case Legacy = 'legacy';
}
