<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F524 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
$t0 = __ltu64($l3, $l2);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 16);
$l7 = $t1;
$t2 = __loadI64($l1 + 8);
$l8 = (int)(($l7 < -6917529027641081856));
$l9 = ($l8) ? ((__shru64($l7, 56)) & 31) : $t2;
$t3 = __ltu64($l9, $l3);
if ($t3) { break 1; }
$t4 = __loadI32($l1);
$l1 = ($l8) ? $l1 : $t4;
do {
$t5 = ($l2 === $l9);
if ($t5) { break 1; }
$t6 = __loadI328S((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = (__s32($t6) <= __s32(4294967231));
if ($t7) { break 3; }
} while (false);
do {
$t8 = ($l3 === $l9);
if ($t8) { break 1; }
$t9 = __loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t10 = (__s32($t9) <= __s32(4294967231));
if ($t10) { break 3; }
} while (false);
do {
$t11 = ($l3 !== $l2);
if ($t11) { break 1; }
$l3 = 0;
$l1 = 0;
$l8 = 1097335;
$l2 = 0;
break 5;
} while (false);
$l3 = __sub64($l3, $l2);
$l10 = __add64($l2, $l1);
do {
$t12 = (($l4 & 1) === 0);
if ($t12) { break 1; }
$l4 = (int)(($l7 === 0));
$t13 = (($l4 | ((int)(__ltu64(23, $l9)))) === 0);
if ($t13) { break 1; }
$l1 = (int)(($l10 === 0));
$l3 = ($l1) ? 0 : $l3;
$t14 = !__ltu64($l3, 2147483648);
if ($t14) { break 4; }
$l8 = ($l1) ? 1097335 : (($l10 & 0xFFFFFFFF));
$l2 = ($l1) ? 0 : (($l4) ? 0 : -5764607523034234880);
$l1 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
break 5;
} while (false);
F1277::run(($l6 + 8) & 0xFFFFFFFF, $l10, $l3, $l5);
$t15 = __loadI64($l6 + 24);
$l2 = $t15;
$t16 = __loadI64($l6 + 16);
$l3 = $t16;
$t17 = __loadI32($l6 + 12);
$l1 = $t17;
$t18 = __loadI32($l6 + 8);
$l8 = $t18;
break 4;
} while (false);
F24::run(4, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F24::run(10, $l5);
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0, $l8);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l3);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
