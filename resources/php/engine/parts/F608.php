<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F608 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
$t0 = __loadI64($l10);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
$t2 = (($l3 & 1) === 0);
if ($t2) { break 1; }
$t3 = __loadI32($l6);
$t4 = __loadF64($l7);
$t5 = __loadF64($l0 + 5928);
$t6 = __loadI64($l8);
$t7 = __loadI328U($l9);
F616::run($l0, $l1, $l2, $t3, $t4, $t5, $t6, $t7, 0);
} while (false);
__storeI64($l10, 0);
__storeI328($l9, 0);
break 2;
} while (false);
$t8 = __loadF64($l7);
__storeF64($l0 + 5928, $t8);
} while (false);
do {
do {
$t9 = $l5 & 255;
if ($t9) { break 1; }
F420::run($l0);
break 2;
} while (false);
F571::run($l0, $l5);
} while (false);
$t10 = __loadI32($l0 + 5992);
$l10 = $t10;
__storeI32($l6, $l10);
$t11 = __loadF64($l0 + 5928);
$l2 = $t11;
__storeF64($l7, $l2);
do {
do {
$t12 = __loadI64($l0 + 5456);
$t13 = !__ltu64($l10, $t12);
if ($t13) { break 1; }
$t14 = __loadI32($l0 + 5448);
$t15 = __loadI64((((($t14 + (__mul32($l10, 920))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
__storeI64($l8, $t15);
do {
do {
$t16 = __loadI328U($l9);
$t17 = $t16;
if ($t17) { break 1; }
$t18 = __loadI64($l0 + 4376);
$t19 = __loadI32($l1 + 84);
$l10 = $t19;
$t20 = !__ltu64($l10, $t18);
if ($t20) { break 4; }
$t21 = __loadI32($l0 + 4368);
$t22 = __loadI328U((((($t21 + (__mul32($l10, 3128))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF));
$t23 = ($t22 !== 1);
if ($t23) { break 2; }
} while (false);
__storeF64($l0 + 5928, $l4 + $l2);
} while (false);
return;
} while (false);
F48::run(286071767, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(286071767, 59);
throw new \RuntimeException('wasm trap: unreachable');
}
}
