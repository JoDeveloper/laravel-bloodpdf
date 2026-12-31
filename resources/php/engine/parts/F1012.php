<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1012 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F59::run(($l4 + 80) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l4 + 96);
$l5 = $t0;
__storeI64($l4 + 264, $l5);
$t1 = __loadI64($l4 + 88);
$l6 = $t1;
__storeI64($l4 + 256, $l6);
$t2 = __loadI32($l4 + 84);
__storeI32($l4 + 252, $t2);
$t3 = __loadI32($l4 + 80);
$l1 = $t3;
__storeI32($l4 + 248, $l1);
$l7 = 0;
do {
do {
do {
do {
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l6;
$t4 = ($l6 !== 0);
if ($t4) { break 1; }
$t5 = ($l5 < 1);
if ($t5) { break 2; }
F61::run(($l4 + 248) & 0xFFFFFFFF);
break 2;
} while (false);
F1338::run(($l4 + 224) & 0xFFFFFFFF, ($l4 + 248) & 0xFFFFFFFF, 0);
$t6 = __loadI328U($l4 + 224);
$t7 = ($t6 === 1);
if ($t7) { break 2; }
$l7 = 0;
$t8 = ($l5 < 1);
if ($t8) { break 1; }
F61::run(($l4 + 248) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
break 2;
} while (false);
$t9 = __loadI64($l4 + 240);
$l7 = $t9;
$t10 = __loadF64($l4 + 232);
$l8 = $t10;
__storeI32($l4 + 108, 0);
__storeI64($l4 + 120, (($l5 === 0)) ? 0 : -5764607523034234880);
__storeI32($l4 + 104, (($l5 < -6917529027641081856)) ? (($l4 + 248) & 0xFFFFFFFF) : $l1);
__storeI64($l4 + 112, $l6);
do {
$t11 = !__ltu64($l6, $l7);
if ($t11) { break 1; }
F41::run(1388537313, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F308::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF, $l7, $l6, 1, 2777074627);
$t12 = __loadI64($l4 + 72);
__storeI64($l4 + 192, $t12);
$t13 = __loadI64($l4 + 64);
__storeI64($l4 + 184, $t13);
$t14 = __loadI64($l4 + 56);
__storeI64($l4 + 176, $t14);
F59::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
$t15 = __loadI64($l4 + 48);
$l5 = $t15;
__storeI64($l4 + 168, $l5);
$t16 = __loadI64($l4 + 40);
__storeI64($l4 + 160, $t16);
$t17 = __loadI64($l4 + 32);
__storeI64($l4 + 152, $t17);
do {
$t18 = __loadI64($l4 + 264);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F61::run(($l4 + 248) & 0xFFFFFFFF);
} while (false);
F1006::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 152) & 0xFFFFFFFF);
__storeI32($l4 + 204, 0);
$t20 = __loadI64($l4 + 24);
$l7 = $t20;
__storeI64($l4 + 216, $l7);
$t21 = __loadI64($l4 + 16);
__storeI64($l4 + 208, $t21);
$t22 = __loadI32($l4 + 8);
__storeI32($l4 + 200, $t22);
do {
$t23 = ($l5 < 1);
if ($t23) { break 1; }
F61::run(($l4 + 152) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 144, 0);
__storeI64($l4 + 136, 21);
__storeI32($l4 + 132, 0);
__storeI32($l4 + 128, 300089);
$t24 = F58::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
$l1 = $t24;
do {
$t25 = ($l7 < 1);
if ($t25) { break 1; }
F61::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t26 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ($t26 === 0) { break 1; } elseif ($t26 === 1) { break 2; } elseif ($t26 === 2) { break 3; } elseif ($t26 === 3) { break 4; } elseif ($t26 === 4) { break 5; } elseif ($t26 === 5) { break 6; } else { break 7; }
} while (false);
$l8 = $l8 * (1.3333333333333333);
break 6;
} while (false);
$l8 = $l8 * (96.0);
break 5;
} while (false);
$l8 = $l8 * (37.79527559055118);
break 4;
} while (false);
$l8 = $l8 * (3.7795275590551185);
break 3;
} while (false);
$l8 = $l3 * $l8;
break 2;
} while (false);
$l8 = $l2 * (__fdiv($l8, (100.0)));
} while (false);
$l5 = \unpack('q', \pack('e', $l8))[1];
$l7 = 1;
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l7);
$__bloodpdfEngineG0 = ($l4 + 272) & 0xFFFFFFFF;
}
}
