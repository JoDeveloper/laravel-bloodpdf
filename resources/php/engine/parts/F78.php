<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F78 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 0;
$l7 = 309776;
do {
do {
do {
do {
$t0 = __ltu64($l2, $l3);
if ($t0) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l5 = 0;
$l8 = 0;
$t1 = __loadI64($l1 + 16);
$l9 = $t1;
$t2 = __loadI64($l1 + 8);
$l10 = (int)(($l9 < -6917529027641081856));
$l9 = ($l10) ? ((__shru64($l9, 56)) & 31) : $t2;
$t3 = !__ltu64($l2, $l9);
if ($t3) { break 1; }
$t4 = __loadI32($l1);
$l6 = ($l10) ? $l1 : $t4;
$l1 = ($l6 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = __loadI328S($l1);
$l7 = $t5;
$t6 = (__s32($l7) <= __s32(4294967231));
if ($t6) { break 2; }
$l8 = (__ltu64($l3, $l9)) ? $l3 : $l9;
do {
$t7 = !__ltu64($l3, $l9);
if ($t7) { break 1; }
$t8 = __loadI328S((($l6 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t9 = (__s32($t8) <= __s32(4294967231));
if ($t9) { break 4; }
} while (false);
do {
$l3 = __sub64($l8, $l2);
$t10 = __ltu64(15, $l3);
if ($t10) { break 1; }
do {
do {
$t11 = __ltu64($l3, 8);
if ($t11) { break 1; }
$t12 = __loadI64($l1);
$l2 = $t12;
$l5 = 0;
$t13 = ($l3 === 8);
if ($t13) { break 2; }
$t14 = __loadI64((((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l5 = __shru64($t14, (__sub64(128, ($l3 << (3 & 63)))));
break 2;
} while (false);
do {
$t15 = __ltu64($l3, 4);
if ($t15) { break 1; }
$l2 = __add64($l3, -4);
$t16 = __loadI6432U((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t17 = __loadI6432U($l1);
$l2 = ($t16 << (($l2 << (3 & 63)) & 63)) | $t17;
$l5 = 0;
break 2;
} while (false);
do {
$t18 = __ltu64($l3, 2);
if ($t18) { break 1; }
$t19 = __loadI6416U($l1);
$l2 = $t19;
$l5 = 0;
$t20 = ($l3 === 2);
if ($t20) { break 2; }
$t21 = __loadI648U($l1 + 2);
$l2 = ($t21 << (16 & 63)) | $l2;
break 2;
} while (false);
$l5 = 0;
$l2 = (($l8 === $l2)) ? 0 : ($l7 & 255);
} while (false);
$l8 = ($l3 << (56 & 63)) | (PHP_INT_MIN);
$l6 = ((__shru64($l2, 32)) & 0xFFFFFFFF);
$l7 = ($l2 & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t22 = __ltu64(23, $l3);
if ($t22) { break 1; }
$t23 = __loadI64($l1 + 8);
$l5 = $t23;
$t24 = __loadI64($l1);
$l2 = $t24;
$l8 = 0;
do {
$t25 = ($l3 === 16);
if ($t25) { break 1; }
$t26 = __loadI64((((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l8 = __shru64($t26, (__sub64(192, ($l3 << (3 & 63)))));
} while (false);
$l8 = (($l3 << (56 & 63)) | $l8) | (PHP_INT_MIN);
$l6 = ((__shru64($l2, 32)) & 0xFFFFFFFF);
$l7 = ($l2 & 0xFFFFFFFF);
break 2;
} while (false);
F1216::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l3, 876632365);
$t27 = __loadI64($l4 + 24);
$l8 = $t27;
$t28 = __loadI64($l4 + 16);
$l5 = $t28;
$t29 = __loadI32($l4 + 12);
$l6 = $t29;
$t30 = __loadI32($l4 + 8);
$l7 = $t30;
} while (false);
__storeI32($l0, $l7);
__storeI32($l0 + 4, $l6);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l8);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F46::run(438316182, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(438316182, 23);
throw new \RuntimeException('wasm trap: unreachable');
}
}
