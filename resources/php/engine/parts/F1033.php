<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1033 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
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
F73::run(($l4 + 112) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
__storeI64($l4 + 216, 0);
__storeI64($l4 + 168, 0);
__storeI64($l4 + 144, $l7);
__storeI64($l4 + 136, $l8);
__storeI64($l4 + 224, 0);
$t6 = __loadF64($l1 + 56);
__storeF64($l4 + 208, $t6);
$t7 = __loadF64($l1 + 48);
__storeF64($l4 + 200, $t7);
$t8 = __loadF64($l1 + 40);
__storeF64($l4 + 192, $t8);
$t9 = __loadF64($l1 + 32);
__storeF64($l4 + 184, $t9);
$t10 = __loadF64($l1 + 24);
__storeF64($l4 + 176, $t10);
$t11 = __loadF64($l1 + 64);
$l3 = $t11;
$t12 = __loadF64($l1 + 72);
__storeF64($l4 + 240, $t12);
__storeF64($l4 + 232, $l3);
__storeI64($l4 + 248, 0);
__storeI64($l4 + 256, 0);
__storeI328($l4 + 268, $l6 ^ 1);
__storeI32($l4 + 264, 0);
$t13 = __loadI64($l2);
__storeI64($l4 + 152, $t13);
$t14 = __loadI64($l2 + 8);
__storeI64($l4 + 160, $t14);
__copy($__bloodpdfEngineM, ($l4 + 304) & 0xFFFFFFFF, $l4, 272);
F922::run(($l4 + 272) & 0xFFFFFFFF, ($l4 + 304) & 0xFFFFFFFF);
do {
do {
do {
$t15 = __loadI328U($l4 + 272);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
$t17 = __loadF64($l4 + 280);
$l3 = $t17;
$t18 = __loadI64($l4 + 432);
$l7 = $t18;
$t19 = __loadI64($l4 + 424);
$l8 = $t19;
$t20 = __loadI64($l4 + 472);
$l9 = $t20;
$t21 = __loadI328U($l4 + 296);
$l1 = $t21;
F923::run(($l4 + 304) & 0xFFFFFFFF);
$t22 = ($l9 !== ((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l8));
if ($t22) { break 2; }
$l7 = 0;
$t23 = $l1 & 1;
if ($t23) { break 3; }
$t24 = F152::run(0.0, $l3);
$l7 = \unpack('q', \pack('e', $t24))[1];
$l5 = 1;
break 3;
} while (false);
F923::run(($l4 + 304) & 0xFFFFFFFF);
} while (false);
$l7 = 0;
} while (false);
__storeI64($l0 + 8, $l7);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 576) & 0xFFFFFFFF;
}
}
