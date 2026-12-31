<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1199 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F157::run(($l4 + 432) & 0xFFFFFFFF, $l1, $l2, $l3);
$l5 = 0;
do {
do {
$t0 = __loadI328U($l4 + 432);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l4 + 456);
__storeI64($l4 + 424, $t2);
$t3 = __loadI64($l4 + 448);
__storeI64($l4 + 416, $t3);
$t4 = __loadI64($l4 + 440);
__storeI64($l4 + 408, $t4);
F59::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 408) & 0xFFFFFFFF);
$t5 = __loadI64($l4 + 160);
$l6 = $t5;
$t6 = __loadI64($l4 + 152);
$l7 = $t6;
$t7 = __loadI32($l4 + 148);
$l2 = $t7;
$t8 = __loadI32($l4 + 144);
$l3 = $t8;
do {
$t9 = __loadI64($l4 + 424);
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F61::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 388, $l2);
__storeI32($l4 + 384, $l3);
__storeI64($l4 + 400, $l6);
__storeI64($l4 + 392, $l7);
do {
do {
$l7 = (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l7;
$t11 = ($l7 === 0);
if ($t11) { break 1; }
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, 1);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, 302843);
$t12 = F76::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 312) & 0xFFFFFFFF);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 2; }
} while (false);
$t14 = ($l6 < 1);
if ($t14) { break 2; }
F61::run(($l4 + 384) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 304, 0);
__storeI64($l4 + 296, 2);
__storeI32($l4 + 292, 0);
__storeI32($l4 + 288, 263190);
do {
do {
do {
do {
do {
$t15 = F76::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 288) & 0xFFFFFFFF);
$t16 = (($t15 & 1) === 0);
if ($t16) { break 1; }
__storeI32($l4 + 196, 0);
__storeI64($l4 + 208, (($l6 === 0)) ? 0 : -5764607523034234880);
__storeI32($l4 + 192, (($l6 < -6917529027641081856)) ? (($l4 + 384) & 0xFFFFFFFF) : $l3);
__storeI64($l4 + 200, $l7);
$l6 = __add64($l7, -2);
$t17 = __ltu64($l7, $l6);
if ($t17) { break 3; }
F308::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF, 0, $l6, 1, 2783598063);
$t18 = __loadI64($l4 + 56);
__storeI64($l4 + 280, $t18);
$t19 = __loadI64($l4 + 48);
__storeI64($l4 + 272, $t19);
$t20 = __loadI64($l4 + 40);
__storeI64($l4 + 264, $t20);
F59::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 264) & 0xFFFFFFFF);
$t21 = __loadI64($l4 + 32);
$l6 = $t21;
__storeI64($l4 + 376, $l6);
$t22 = __loadI64($l4 + 24);
__storeI64($l4 + 368, $t22);
$t23 = __loadI64($l4 + 16);
__storeI64($l4 + 360, $t23);
do {
$t24 = __loadI64($l4 + 400);
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F61::run(($l4 + 384) & 0xFFFFFFFF);
} while (false);
F77::run($l4, ($l4 + 360) & 0xFFFFFFFF);
$t26 = __loadI64($l4 + 8);
$l8 = $t26;
$t27 = __loadI64($l4);
$l7 = $t27;
do {
$t28 = ($l6 < 1);
if ($t28) { break 1; }
F61::run(($l4 + 360) & 0xFFFFFFFF);
} while (false);
$l5 = 1;
$t29 = ($l7 === 1);
if ($t29) { break 2; }
break 5;
} while (false);
__storeI64($l4 + 256, 0);
__storeI64($l4 + 248, 2);
__storeI32($l4 + 244, 0);
__storeI32($l4 + 240, 263825);
do {
$t30 = F76::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 1; }
__storeI32($l4 + 172, 0);
__storeI64($l4 + 184, (($l6 === 0)) ? 0 : -5764607523034234880);
__storeI32($l4 + 168, (($l6 < -6917529027641081856)) ? (($l4 + 384) & 0xFFFFFFFF) : $l3);
__storeI64($l4 + 176, $l7);
$l6 = __add64($l7, -2);
$t32 = __ltu64($l7, $l6);
if ($t32) { break 4; }
F308::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF, 0, $l6, 1, 2783598063);
$t33 = __loadI64($l4 + 120);
__storeI64($l4 + 232, $t33);
$t34 = __loadI64($l4 + 112);
__storeI64($l4 + 224, $t34);
$t35 = __loadI64($l4 + 104);
__storeI64($l4 + 216, $t35);
F59::run(($l4 + 80) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
$t36 = __loadI64($l4 + 96);
$l7 = $t36;
__storeI64($l4 + 352, $l7);
$t37 = __loadI64($l4 + 88);
__storeI64($l4 + 344, $t37);
$t38 = __loadI64($l4 + 80);
__storeI64($l4 + 336, $t38);
do {
$t39 = __loadI64($l4 + 400);
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F61::run(($l4 + 384) & 0xFFFFFFFF);
} while (false);
F77::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF);
$t41 = __loadI64($l4 + 72);
$l6 = $t41;
$t42 = __loadI64($l4 + 64);
$l5 = $t42;
$t43 = ($l7 < 1);
if ($t43) { break 7; }
F61::run(($l4 + 336) & 0xFFFFFFFF);
break 7;
} while (false);
F77::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 384) & 0xFFFFFFFF);
$t44 = __loadI64($l4 + 136);
$l5 = $t44;
$t45 = __loadI64($l4 + 128);
$l6 = $t45;
do {
$t46 = __loadI64($l4 + 400);
$t47 = ($t46 < 1);
if ($t47) { break 1; }
F61::run(($l4 + 384) & 0xFFFFFFFF);
} while (false);
$t48 = ($l6 !== 1);
if ($t48) { break 4; }
$l6 = \unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (0.75))))[1];
$l5 = 1;
break 6;
} while (false);
$l6 = \unpack('q', \pack('e', ((\unpack('e', \pack('q', $l8))[1]) * (0.75))))[1];
break 5;
} while (false);
F38::run(1391799031, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1391799031, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
} while (false);
$l6 = 0;
} while (false);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 464) & 0xFFFFFFFF;
}
}
