<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1581 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F672::run(($l4 + 368) & 0xFFFFFFFF, $l1, $l2, $l3);
$l5 = 0;
do {
do {
$t0 = __loadI328U($l4 + 368);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l4 + 392);
__storeI64($l4 + 360, $t2);
$t3 = __loadI64($l4 + 384);
__storeI64($l4 + 352, $t3);
$t4 = __loadI64($l4 + 376);
__storeI64($l4 + 344, $t4);
F65::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF);
$t5 = __loadI64($l4 + 168);
$l6 = $t5;
$t6 = __loadI64($l4 + 160);
$l7 = $t6;
$t7 = __loadI32($l4 + 156);
$l2 = $t7;
$t8 = __loadI32($l4 + 152);
$l3 = $t8;
do {
$t9 = __loadI64($l4 + 360);
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F64::run(($l4 + 344) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 324, $l2);
__storeI32($l4 + 320, $l3);
__storeI64($l4 + 336, $l6);
__storeI64($l4 + 328, $l7);
do {
do {
$l7 = (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l7;
$t11 = ($l7 === 0);
if ($t11) { break 1; }
$t12 = F830::run(($l4 + 320) & 0xFFFFFFFF, 1246304);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 2; }
} while (false);
$t14 = ($l6 < 1);
if ($t14) { break 2; }
F64::run(($l4 + 320) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
$t15 = F830::run(($l4 + 320) & 0xFFFFFFFF, 1229352);
$t16 = (($t15 & 1) === 0);
if ($t16) { break 1; }
__storeI32($l4 + 204, 0);
__storeI64($l4 + 216, (($l6 === 0)) ? 0 : -5764607523034234880);
__storeI32($l4 + 200, (($l6 < -6917529027641081856)) ? (($l4 + 320) & 0xFFFFFFFF) : $l3);
__storeI64($l4 + 208, $l7);
$l6 = __add64($l7, -2);
$t17 = __ltu64($l7, $l6);
if ($t17) { break 3; }
F531::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF, 0, $l6, 1, 2783598063);
$t18 = __loadI64($l4 + 64);
__storeI64($l4 + 264, $t18);
$t19 = __loadI64($l4 + 56);
__storeI64($l4 + 256, $t19);
$t20 = __loadI64($l4 + 48);
__storeI64($l4 + 248, $t20);
F65::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 248) & 0xFFFFFFFF);
$t21 = __loadI64($l4 + 40);
$l6 = $t21;
__storeI64($l4 + 312, $l6);
$t22 = __loadI64($l4 + 32);
__storeI64($l4 + 304, $t22);
$t23 = __loadI64($l4 + 24);
__storeI64($l4 + 296, $t23);
do {
$t24 = __loadI64($l4 + 336);
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F64::run(($l4 + 320) & 0xFFFFFFFF);
} while (false);
F832::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 296) & 0xFFFFFFFF);
$t26 = __loadI64($l4 + 16);
$l8 = $t26;
$t27 = __loadI64($l4 + 8);
$l7 = $t27;
do {
$t28 = ($l6 < 1);
if ($t28) { break 1; }
F64::run(($l4 + 296) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
$l6 = 0;
$t29 = ($l7 !== 1);
if ($t29) { break 6; }
$l6 = \unpack('q', \pack('e', ((\unpack('e', \pack('q', $l8))[1]) * (0.75))))[1];
break 2;
} while (false);
do {
$t30 = F830::run(($l4 + 320) & 0xFFFFFFFF, 1229304);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 1; }
__storeI32($l4 + 180, 0);
__storeI64($l4 + 192, (($l6 === 0)) ? 0 : -5764607523034234880);
__storeI32($l4 + 176, (($l6 < -6917529027641081856)) ? (($l4 + 320) & 0xFFFFFFFF) : $l3);
__storeI64($l4 + 184, $l7);
$l6 = __add64($l7, -2);
$t32 = __ltu64($l7, $l6);
if ($t32) { break 4; }
F531::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 0, $l6, 1, 2783598063);
$t33 = __loadI64($l4 + 128);
__storeI64($l4 + 240, $t33);
$t34 = __loadI64($l4 + 120);
__storeI64($l4 + 232, $t34);
$t35 = __loadI64($l4 + 112);
__storeI64($l4 + 224, $t35);
F65::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF);
$t36 = __loadI64($l4 + 104);
$l7 = $t36;
__storeI64($l4 + 288, $l7);
$t37 = __loadI64($l4 + 96);
__storeI64($l4 + 280, $t37);
$t38 = __loadI64($l4 + 88);
__storeI64($l4 + 272, $t38);
do {
$t39 = __loadI64($l4 + 336);
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F64::run(($l4 + 320) & 0xFFFFFFFF);
} while (false);
F832::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF);
$t41 = __loadI64($l4 + 80);
$l6 = $t41;
$t42 = __loadI64($l4 + 72);
$l5 = $t42;
$t43 = ($l7 < 1);
if ($t43) { break 6; }
F64::run(($l4 + 272) & 0xFFFFFFFF);
break 6;
} while (false);
F832::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 320) & 0xFFFFFFFF);
$t44 = __loadI64($l4 + 144);
$l8 = $t44;
$t45 = __loadI64($l4 + 136);
$l7 = $t45;
do {
$t46 = __loadI64($l4 + 336);
$t47 = ($t46 < 1);
if ($t47) { break 1; }
F64::run(($l4 + 320) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
$t48 = ($l7 !== 1);
if ($t48) { break 5; }
$l6 = \unpack('q', \pack('e', ((\unpack('e', \pack('q', $l8))[1]) * (0.75))))[1];
} while (false);
$l5 = 1;
break 4;
} while (false);
F45::run(1391799031, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1391799031, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
} while (false);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 400) & 0xFFFFFFFF;
}
}
