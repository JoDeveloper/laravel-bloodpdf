<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1251 {
public static function run($l0, $l1, $l2) {
$t0 = namespace\__loadI32($l2 + 1976);
$t1 = namespace\__loadI64((($l2 + 1984) & 0xFFFFFFFF));
$t2 = namespace\__loadI3216U($l2 + 3036);
$t3 = namespace\__loadI328U($l2 + 3073);
$l3 = (F1239::run($l1, $t0, $t1, $t2, $t3, 100.0));
$l4 = (namespace\__loadF64($l2 + 2832));
$l5 = (F110::run($l1, $l3, $l4));
$l6 = (F111::run($l1, $l3, $l4));
namespace\__storeF64($l0 + 24, (F1748::run($l1, $l3, $l4)));
namespace\__storeF64($l0 + 16, -$l6);
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeF64($l0, $l4);
}
}
