<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F809 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
$t0 = namespace\__loadI32($l0 + 3224);
$t1 = namespace\__loadF64($l0 + 3144);
$l4 = (F752::run($l0, $l1, $l2, $l3, $l4, $l5, $t0, $t1, $l6));
$t3 = namespace\__loadF64($l0 + 3144);
if (((((int)(($l4 > $t3))) === 0))) { goto B1; }
namespace\__storeI328($l0 + 3270, 0);
B1:
namespace\__storeF64($l0 + 3144, $l4);
}
}
