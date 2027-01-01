<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2408 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$t0 = F283::run($l0, 624, 4259886273);
$l7 = $t0;
__storeF64($l7 + 48, $l5);
__storeI32($l7 + 40, $l4);
__storeF64($l7 + 32, $l2);
__storeF64($l7 + 24, $l3);
__storeF64($l7 + 16, $l2);
__storeF64($l7 + 8, $l1);
$l4 = $l6 & 255;
__storeI328($l7 + 56, ($l4) ? $l6 : 2);
__storeI328($l7, ($l4) ? 23 : 22);
$t1 = __loadI64($l0 + 8);
__storeI64($l0 + 8, __add64($t1, 1));
}
}
