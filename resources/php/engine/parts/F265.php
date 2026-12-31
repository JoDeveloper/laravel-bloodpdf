<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F265 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$l6 = ($l1 & 0xFFFFFFFF);
$t0 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l7 = $t0;
$t1 = ($l7 < 1);
if ($t1) { break 1; }
$t2 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l8 = $t2;
$t3 = __ltu64($l7, $l8);
if ($t3) { break 1; }
$t4 = __ltu64((__sub64($l7, $l8)), $l3);
if ($t4) { break 1; }
$t5 = __loadI64($l6);
$l9 = $t5;
$t6 = ($l9 === 0);
if ($t6) { break 1; }
do {
$t7 = ($l3 !== 1);
if ($t7) { break 1; }
$l10 = ($l9 & 0xFFFFFFFF);
$t8 = __loadI328U((($l2 & 0xFFFFFFFF)));
__storeI328((($l10 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t8);
$l3 = __add64($l8, 1);
__storeI64((($l6 + 8) & 0xFFFFFFFF), $l3);
$t9 = !__ltu64($l7, 2147483648);
if ($t9) { break 3; }
$l6 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t10 = __ltu64($l3, 33);
if ($t10) { break 1; }
F2226::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l9, $l8, $l7, $l2, $l3);
$t11 = __loadI64($l5 + 40);
$l7 = $t11;
$t12 = __loadI64($l5 + 32);
$l3 = $t12;
$t13 = __loadI32($l5 + 28);
$l6 = $t13;
$t14 = __loadI32($l5 + 24);
$l10 = $t14;
break 4;
} while (false);
F2010::run(__add64($l9, $l8), $l2, $l3);
$l3 = __add64($l8, $l3);
__storeI64((($l6 + 8) & 0xFFFFFFFF), $l3);
$t15 = !__ltu64(($l3 | $l7), 2147483648);
if ($t15) { break 2; }
$l6 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
$l10 = ($l9 & 0xFFFFFFFF);
break 3;
} while (false);
F301::run($l5, $l1, $l2, $l3, $l4);
$t16 = __loadI64($l5 + 16);
$l7 = $t16;
$t17 = __loadI64($l5 + 8);
$l3 = $t17;
$t18 = __loadI32($l5 + 4);
$l6 = $t18;
$t19 = __loadI32($l5);
$l10 = $t19;
break 2;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0, $l10);
__storeI32($l0 + 4, $l6);
__storeI64($l0 + 8, $l3);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
