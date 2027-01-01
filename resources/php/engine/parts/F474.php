<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F474 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$l5 = 0;
$l6 = 1097345;
do {
do {
$t0 = __loadI64($l1 + 152);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
$l4 = 0;
$t2 = __loadI32($l1 + 144);
$l2 = ($t2 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t3 = __loadI328U($l2 + 26);
$t4 = (((($t3 + 4294967292) & 0xFFFFFFFF) & 255) < 254);
if ($t4) { break 1; }
$l7 = 0;
$t5 = __loadI32($l2 + 16);
$l8 = $t5;
$t6 = ($l8 === 0);
if ($t6) { break 2; }
do {
$l9 = $l8;
$t7 = __loadI32($l2 + 12);
$l2 = $t7;
$l7 = __add64($l9, $l2);
$t8 = __loadI64($l1 + 208);
$l4 = $t8;
$t9 = __loadI64($l1 + 200);
$l5 = (int)(($l4 < -6917529027641081856));
$l4 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t9;
$t10 = !__ltu64($l4, $l7);
if ($t10) { break 1; }
$l4 = 0;
$l5 = 0;
$l6 = 1097345;
break 2;
} while (false);
do {
do {
$t11 = __loadI32($l1 + 192);
$l5 = ($l5) ? (($l1 + 192) & 0xFFFFFFFF) : $t11;
$l1 = ($l5 + $l2) & 0xFFFFFFFF;
$t12 = __loadI328S($l1);
$t13 = (__s32($t12) <= __s32(4294967231));
if ($t13) { break 1; }
do {
$t14 = ($l7 === $l4);
if ($t14) { break 1; }
$t15 = __loadI328S((($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t16 = (__s32($t15) <= __s32(4294967231));
if ($t16) { break 3; }
} while (false);
F645::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l9, 4102055633);
$t17 = __loadI64($l3 + 24);
$l7 = $t17;
$t18 = __loadI64($l3 + 16);
$l4 = $t18;
$t19 = __loadI32($l3 + 12);
$l5 = $t19;
$t20 = __loadI32($l3 + 8);
$l6 = $t20;
break 4;
} while (false);
F52::run(2051027816, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(2051027816, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l5);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
