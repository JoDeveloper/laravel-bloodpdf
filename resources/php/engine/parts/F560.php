<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F560 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F307::run(($l3 + 56) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = __loadI328U($l3 + 56);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l3 + 80);
__storeI64($l3 + 104, $t2);
$t3 = __loadI64($l3 + 72);
__storeI64($l3 + 96, $t3);
$t4 = __loadI64($l3 + 64);
__storeI64($l3 + 88, $t4);
__storeI64($l3 + 48, 0);
__storeI64($l3 + 40, 1);
__storeI32($l3 + 36, 0);
__storeI32($l3 + 32, 302843);
do {
do {
do {
do {
$l4 = ($l3 + 64) & 0xFFFFFFFF;
$t5 = F76::run($l4, ($l3 + 32) & 0xFFFFFFFF);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 1; }
do {
$t7 = __loadI64($l3 + 104);
$l5 = $t7;
$l6 = __shru64($l5, 56);
$t8 = __loadI64($l3 + 96);
$l7 = $t8;
$l8 = (int)(($l5 < -6917529027641081856));
$t9 = !__ltu64(1, (($l8) ? ($l6 & 30) : $l7));
if ($t9) { break 1; }
$t10 = __loadI32($l3 + 88);
$l0 = ($l8) ? (($l3 + 88) & 0xFFFFFFFF) : $t10;
do {
$l5 = ($l8) ? ($l6 & 31) : $l7;
$t11 = ($l5 === 0);
if ($t11) { break 1; }
$t12 = __loadI328S($l0);
$t13 = (__s32($t12) <= __s32(4294967231));
if ($t13) { break 4; }
} while (false);
$l5 = __add64($l5, -1);
$t14 = __loadI328S((($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t15 = (__s32($t14) <= __s32(4294967231));
if ($t15) { break 4; }
__storeI64($l3 + 24, -5764607523034234880);
__storeI64($l3 + 16, $l5);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l0);
$t16 = F635::run(($l3 + 8) & 0xFFFFFFFF, 0.0);
$l2 = $t16;
do {
$t17 = __loadI64($l3 + 104);
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F61::run(($l3 + 88) & 0xFFFFFFFF);
} while (false);
$l2 = __fdiv(($l1 * $l2), (100.0));
break 7;
} while (false);
$t19 = ($l5 < 1);
if ($t19) { break 5; }
break 4;
} while (false);
$t20 = __loadI64($l3 + 104);
$t21 = ($t20 >= 1);
if ($t21) { break 3; }
break 4;
} while (false);
F46::run(1014174663, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1014174663, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run($l4);
} while (false);
$t22 = F302::run($l0, $l2);
$l2 = $t22;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
return $l2;
}
}
