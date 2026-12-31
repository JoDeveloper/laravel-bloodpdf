<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2061 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$t0 = __ltu64($l4, $l3);
if ($t0) { break 1; }
$t1 = __ltu64($l2, $l4);
if ($t1) { break 1; }
do {
$t2 = ($l3 === $l2);
if ($t2) { break 1; }
$t3 = __loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t4 = (__s32($t3) <= __s32(4294967231));
if ($t4) { break 3; }
} while (false);
do {
$t5 = ($l4 === $l2);
if ($t5) { break 1; }
$t6 = __loadI328S((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = (__s32($t6) <= __s32(4294967231));
if ($t7) { break 4; }
} while (false);
do {
$t8 = ($l4 === $l3);
if ($t8) { break 1; }
$l2 = __sub64($l4, $l3);
$l1 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t9 = __loadI64($l0 + 8);
$l4 = $t9;
$t10 = __loadI64($l0 + 16);
$l3 = $t10;
do {
$t11 = __loadI32($l0);
$l6 = $t11;
$t12 = ($l6 === 0);
if ($t12) { break 1; }
$t13 = ($l3 < 1);
if ($t13) { break 1; }
$t14 = __ltu64($l3, $l4);
if ($t14) { break 1; }
$t15 = __ltu64((__sub64($l3, $l4)), $l2);
if ($t15) { break 1; }
do {
$l7 = ($l2 & 0xFFFFFFFF);
$t16 = ($l7 === 0);
if ($t16) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l7);
} while (false);
__storeI64($l0 + 8, __add64($l4, $l2));
break 2;
} while (false);
__storeI64($l5 + 40, $l3);
__storeI64($l5 + 32, $l4);
__storeI32($l5 + 24, $l6);
$t17 = __loadI32($l0 + 4);
__storeI32($l5 + 28, $t17);
F265::run($l5, (($l5 + 24) & 0xFFFFFFFF), $l1, $l2, 1140726275);
$t18 = __loadI32($l5);
$l1 = $t18;
$t19 = __loadI32($l5 + 4);
$l6 = $t19;
$t20 = __loadI64($l5 + 8);
$l4 = $t20;
$t21 = __loadI64($l5 + 16);
__storeI64($l0 + 16, $t21);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
return;
} while (false);
F41::run(570363137, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(570363137, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(570363137, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
