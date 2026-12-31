<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1804 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI328($l4 + 88, 0);
__storeI328($l4, 0);
$t0 = __loadI64($l1);
__storeI64($l4 + 112, $t0);
$t1 = __loadI64($l1 + 8);
__storeI64($l4 + 120, $t1);
$t2 = __loadI64($l1 + 16);
$l5 = $t2;
__storeI64($l4 + 128, $l5);
$l6 = (int)(($l3 < (0.0)));
$l7 = ($l6) ? 0 : (\unpack('q', \pack('e', $l3))[1]);
$l8 = ($l6 ^ 1);
$t3 = __loadI328U($l2);
$l6 = $t3;
do {
do {
$t4 = ($l5 > 0);
if ($t4) { break 1; }
$t5 = ($l5 !== -5764607523034234880);
if ($t5) { break 2; }
} while (false);
F179::run(($l4 + 112) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
__storeI64($l4 + 168, 0);
__storeI64($l4 + 144, $l7);
__storeI64($l4 + 136, $l8);
__storeI64($l4 + 232, 0);
__storeI64($l4 + 240, 0);
__storeI32($l4 + 248, 0);
$t6 = __loadF64($l1 + 64);
__storeF64($l4 + 216, $t6);
$t7 = __loadF64($l1 + 56);
__storeF64($l4 + 208, $t7);
$t8 = __loadF64($l1 + 48);
__storeF64($l4 + 200, $t8);
$t9 = __loadF64($l1 + 40);
__storeF64($l4 + 192, $t9);
$t10 = __loadF64($l1 + 32);
__storeF64($l4 + 184, $t10);
$t11 = __loadF64($l1 + 24);
__storeF64($l4 + 176, $t11);
$t12 = __loadF64($l1 + 72);
__storeF64($l4 + 224, $t12);
$t13 = __loadI64($l2);
__storeI64($l4 + 152, $t13);
$t14 = __loadI64($l2 + 8);
__storeI64($l4 + 160, $t14);
__storeI328($l4 + 252, $l6 ^ 1);
__copy($__bloodpdfEngineM, ($l4 + 288) & 0xFFFFFFFF, $l4, 256);
F207::run(($l4 + 256) & 0xFFFFFFFF, ($l4 + 288) & 0xFFFFFFFF);
do {
do {
do {
$t15 = __loadI328U($l4 + 256);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
$t17 = __loadI328U($l4 + 280);
$l1 = $t17;
$t18 = __loadF64($l4 + 264);
$l3 = $t18;
$t19 = __loadI64($l4 + 416);
$l7 = $t19;
$t20 = __loadI64($l4 + 408);
$l8 = $t20;
$t21 = __loadI64($l4 + 456);
$l9 = $t21;
F1000::run(($l4 + 288) & 0xFFFFFFFF);
$t22 = ($l9 !== ((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l8));
if ($t22) { break 2; }
$t23 = $l1 & 1;
if ($t23) { break 2; }
$l7 = 1;
$t24 = ($l3 < (0.0));
if ($t24) { break 3; }
$l8 = \unpack('q', \pack('e', $l3))[1];
$t25 = __ltu64(9218868437227405312, ($l8 & 9223372036854775807));
if ($t25) { break 3; }
$l5 = (($l3 > (0.0))) ? $l8 : 0;
break 3;
} while (false);
F1000::run(($l4 + 288) & 0xFFFFFFFF);
} while (false);
$l7 = 0;
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l7);
$__bloodpdfEngineG0 = ($l4 + 544) & 0xFFFFFFFF;
}
}
