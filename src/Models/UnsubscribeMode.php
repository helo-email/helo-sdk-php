<?php

declare(strict_types=1);

namespace HeloEmail\Sdk\Models;

/**
 * Who handles unsubscribes for a channel's broadcasts.
 *
 * - `helo`: Helo adds its own unsubscribe link and `List-Unsubscribe` header, and suppresses
 * recipients who unsubscribe.
 * - `delegated`: each broadcast message supplies its own `List-Unsubscribe` URL. Helo proxies it,
 * forwards one-click unsubscribes to it, and suppresses the recipient itself only if that URL
 * stops working.
 * - `external`: the message's own `List-Unsubscribe` header is sent unchanged, and Helo handles no
 * unsubscribes. Must be enabled for the account first.
 */
enum UnsubscribeMode: string
{
    case Helo = 'helo';
    case Delegated = 'delegated';
    case External = 'external';
}
