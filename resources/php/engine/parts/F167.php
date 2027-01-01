<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F167 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0.0;
$l9 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
do {
$l2 = $l2 & 1;
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = __loadF64($l1 + 288);
$l9 = $t1;
$t2 = __loadF64($l1 + 280);
$l8 = $t2;
} while (false);
__storeI32($l0 + 104, $l3);
__storeF64($l0 + 80, $l7);
__storeF64($l0 + 24, $l9);
__storeF64($l0 + 16, $l8);
__storeF64($l0 + 8, $l6);
__storeF64($l0, $l5);
__storeI328($l0 + 120, $l2);
__storeI328($l0 + 121, $l4 & 1);
$t3 = __loadI32($l1 + 328);
__storeI32($l0 + 108, $t3);
$t4 = __loadI64($l1 + 332);
__storeI64($l0 + 112, $t4);
$t5 = __loadF64($l1 + 304);
__storeF64($l0 + 96, $t5);
$t6 = __loadF64($l1 + 296);
__storeF64($l0 + 88, $t6);
$t7 = __loadF64($l1 + 256);
__storeF64($l0 + 72, $t7);
$t8 = __loadF64($l1 + 248);
__storeF64($l0 + 64, $t8);
$t9 = __loadF64($l1 + 240);
__storeF64($l0 + 56, $t9);
$t10 = __loadF64($l1 + 232);
__storeF64($l0 + 48, $t10);
$t11 = __loadF64($l1 + 216);
$l8 = $t11;
__storeF64($l0 + 32, $l8);
$t12 = __loadF64($l1 + 224);
$l9 = $t12;
__storeF64($l0 + 40, (($l9 > (0.0))) ? $l9 : $l8);
}
}
