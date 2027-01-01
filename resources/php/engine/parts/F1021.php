<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1021 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 72) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 88);
$l3 = $t0;
__storeI64($l2 + 160, $l3);
$t1 = __loadI64($l2 + 80);
__storeI64($l2 + 152, $t1);
$t2 = __loadI64($l2 + 72);
__storeI64($l2 + 144, $t2);
F829::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 144) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 64);
$l4 = $t3;
$t4 = __loadI64($l2 + 56);
$l5 = $t4;
$t5 = __loadI32($l2 + 52);
$l1 = $t5;
$t6 = __loadI32($l2 + 48);
$l6 = $t6;
do {
$t7 = ($l3 < 1);
if ($t7) { break 1; }
F64::run(($l2 + 144) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 184, $l4);
__storeI64($l2 + 176, $l5);
__storeI32($l2 + 172, $l1);
__storeI32($l2 + 168, $l6);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, 118);
__storeI32($l2 + 120, 1085115);
__storeI32($l2 + 124, 0);
do {
do {
do {
$t8 = F63::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF);
$l1 = $t8;
$t9 = (__s32($l1) < __s32(0));
if ($t9) { break 1; }
$l5 = 1;
do {
$t10 = ($l4 < 1);
if ($t10) { break 1; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
$l4 = 4641240890982006784;
$t11 = ($l1 >= 8);
if ($t11) { break 2; }
$t12 = __loadI64((($l1 << (3 & 31)) & 0xFFFFFFFF) + 1225296);
$l4 = $t12;
break 2;
} while (false);
do {
do {
$t13 = F830::run(($l2 + 168) & 0xFFFFFFFF, 1246304);
$t14 = (($t13 & 1) === 0);
if ($t14) { break 1; }
$l5 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
$l3 = __add64($l5, -1);
$t15 = __ltu64($l5, $l3);
if ($t15) { break 4; }
F67::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF, 0, $l3);
$t16 = __loadI64($l2 + 40);
$l5 = $t16;
__storeI64($l2 + 112, $l5);
$t17 = __loadI64($l2 + 32);
__storeI64($l2 + 104, $t17);
$t18 = __loadI64($l2 + 24);
__storeI64($l2 + 96, $t18);
do {
$t19 = ($l4 < 1);
if ($t19) { break 1; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
F832::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF);
$t20 = __loadI64($l2 + 16);
$l4 = $t20;
$t21 = __loadI64($l2 + 8);
$l3 = $t21;
do {
$t22 = ($l5 < 1);
if ($t22) { break 1; }
F64::run(($l2 + 96) & 0xFFFFFFFF);
} while (false);
$l5 = 1;
$t23 = ($l3 !== 1);
if ($t23) { break 2; }
$t24 = (((int)(((\unpack('e', \pack('q', $l4))[1]) >= (0.0)))) === 0);
if ($t24) { break 2; }
break 3;
} while (false);
$t25 = ($l4 < 1);
if ($t25) { break 1; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
$l4 = 0;
} while (false);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l2 + 192) & 0xFFFFFFFF;
return;
} while (false);
F45::run(182148072, 37);
throw new \RuntimeException('wasm trap: unreachable');
}
}
