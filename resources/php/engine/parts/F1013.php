<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1013 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F59::run(($l2 + 48) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 64);
$l3 = $t0;
__storeI64($l2 + 184, $l3);
$t1 = __loadI64($l2 + 56);
$l4 = $t1;
__storeI64($l2 + 176, $l4);
$t2 = __loadI32($l2 + 52);
__storeI32($l2 + 172, $t2);
$t3 = __loadI32($l2 + 48);
$l1 = $t3;
__storeI32($l2 + 168, $l1);
$l5 = 0;
do {
do {
do {
do {
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4;
$t4 = ($l4 !== 0);
if ($t4) { break 1; }
$t5 = ($l3 < 1);
if ($t5) { break 2; }
F61::run(($l2 + 168) & 0xFFFFFFFF);
break 2;
} while (false);
F1338::run(($l2 + 144) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF, 0);
$t6 = __loadI328U($l2 + 144);
$t7 = ($t6 === 1);
if ($t7) { break 2; }
$l5 = 0;
$t8 = ($l3 < 1);
if ($t8) { break 1; }
F61::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
$l3 = 0;
break 2;
} while (false);
$t9 = __loadI64($l2 + 160);
$l5 = $t9;
$t10 = __loadF64($l2 + 152);
$l6 = $t10;
__storeI32($l2 + 76, 0);
__storeI64($l2 + 88, (($l3 === 0)) ? 0 : -5764607523034234880);
__storeI32($l2 + 72, (($l3 < -6917529027641081856)) ? (($l2 + 168) & 0xFFFFFFFF) : $l1);
__storeI64($l2 + 80, $l4);
do {
$t11 = !__ltu64($l4, $l5);
if ($t11) { break 1; }
F41::run(742123190, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F308::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, $l5, $l4, 1, 1484246381);
$t12 = __loadI64($l2 + 40);
__storeI64($l2 + 112, $t12);
$t13 = __loadI64($l2 + 32);
__storeI64($l2 + 104, $t13);
$t14 = __loadI64($l2 + 24);
__storeI64($l2 + 96, $t14);
F59::run($l2, ($l2 + 96) & 0xFFFFFFFF);
$t15 = __loadI64($l2 + 16);
$l3 = $t15;
$t16 = __loadI64($l2 + 8);
$l5 = $t16;
$t17 = __loadI32($l2 + 4);
$l7 = $t17;
$t18 = __loadI32($l2);
$l1 = $t18;
do {
$t19 = __loadI64($l2 + 184);
$t20 = ($t19 < 1);
if ($t20) { break 1; }
F61::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 124, $l7);
__storeI32($l2 + 120, $l1);
__storeI64($l2 + 136, $l3);
__storeI64($l2 + 128, $l5);
do {
do {
$l7 = (int)(($l3 < -6917529027641081856));
$l4 = ($l7) ? ((__shru64($l3, 56)) & 31) : $l5;
$t21 = ($l4 !== 1);
if ($t21) { break 1; }
$t22 = __loadI328U((($l7) ? (($l2 + 120) & 0xFFFFFFFF) : $l1));
$t23 = ($t22 !== 37);
if ($t23) { break 1; }
do {
$t24 = ($l3 < 1);
if ($t24) { break 1; }
F61::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
$l6 = __fdiv($l6, (100.0));
break 2;
} while (false);
do {
$t25 = ($l3 < 1);
if ($t25) { break 1; }
F61::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
$l3 = 0;
$t26 = (((int)(($l4 === 0))) === 0);
if ($t26) { break 2; }
} while (false);
$l3 = (($l6 < (0.0))) ? 0 : ((($l6 > (1.0))) ? 4607182418800017408 : (\unpack('q', \pack('e', $l6))[1]));
$l5 = 1;
} while (false);
__storeI64($l0 + 8, $l3);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l2 + 192) & 0xFFFFFFFF;
}
}
