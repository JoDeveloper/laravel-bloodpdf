<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F195 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l9 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
do {
$t0 = __loadI32($l1 + 3256);
$l10 = $t0;
$t1 = ($l10 <= 127);
if ($t1) { break 1; }
F143::run($l0, 6, 0);
break 2;
} while (false);
__storeI32($l1 + 3256, ($l10 + 1) & 0xFFFFFFFF);
$l10 = 0;
do {
$t2 = __loadI64($l1 + 1344);
$t3 = !__ltu64($l3, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 1336);
$t5 = __loadI32((($t4 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t5;
} while (false);
F203::run(($l9 + 8) & 0xFFFFFFFF, $l1, $l3);
$t6 = __loadI32($l9 + 8);
$l11 = $t6;
$t7 = __loadI64($l9 + 16);
$l12 = $t7;
F204::run($l0, $l1, $l2, $l3, $l10, (($l12 === 0)) ? 437376 : $l11, $l12, $l4, $l5, $l6, $l7, $l8);
do {
$t8 = __loadI64($l9 + 24);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
F70::run($l11);
} while (false);
$t10 = __loadI32($l1 + 3256);
$l3 = $t10;
$l0 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t11 = ($l0 > $l3);
if ($t11) { break 2; }
__storeI32($l1 + 3256, $l0);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 32) & 0xFFFFFFFF;
return;
} while (false);
F38::run(544628883, 43);
throw new \RuntimeException('wasm trap: unreachable');
}
}
