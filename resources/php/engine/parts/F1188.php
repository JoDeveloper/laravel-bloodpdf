<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1188 {
public static function run($l0, $l1, $l2) {
$t0 = namespace\__loadI32($l2 + 1952);
$t1 = namespace\__loadI64((($l2 + 1960) & 0xFFFFFFFF));
$t2 = namespace\__loadI3216U($l2 + 3012);
$t3 = namespace\__loadI328U($l2 + 3049);
$l3 = (F1176::run($l1, $t0, $t1, $t2, $t3, 100.0));
$l4 = (namespace\__loadF64($l2 + 2808));
$l5 = (F117::run($l1, $l3, $l4));
$l6 = (F118::run($l1, $l3, $l4));
namespace\__storeF64($l0 + 24, (F1722::run($l1, $l3, $l4)));
namespace\__storeF64($l0 + 16, -$l6);
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeF64($l0, $l4);
}
}
