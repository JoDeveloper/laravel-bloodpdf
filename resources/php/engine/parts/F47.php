<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F47 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI32(0 + 433088);
$l3 = $t0;
$t1 = __loadI64(0 + 433104);
$l4 = $t1;
$l5 = (int)(($l4 === 0));
$l6 = ($l5) ? 433112 : $l3;
$t2 = __loadI64($l0 + 16);
$l7 = $t2;
$t3 = __loadI64($l0 + 8);
$l8 = $t3;
$t4 = __loadI64($l0);
$l9 = $t4;
do {
do {
do {
$t5 = __loadI64(0 + 433096);
$l10 = $t5;
$t6 = !__ltu64($l10, (($l5) ? 64 : $l4));
if ($t6) { break 1; }
$l0 = $l6;
break 2;
} while (false);
$l11 = ($l5) ? 128 : ($l4 << (1 & 63));
$t7 = !__ltu64($l4, $l11);
if ($t7) { break 2; }
$t8 = __ltu64(67108863, $l11);
if ($t8) { break 2; }
$t9 = F14::run(((($l11 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF);
$l0 = $t9;
$t10 = ($l0 === 0);
if ($t10) { break 2; }
do {
$t11 = ($l10 === 0);
if ($t11) { break 1; }
$l12 = ((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
$t12 = ($l12 === 0);
if ($t12) { break 1; }
__copy($__bloodpdfEngineM, $l0, $l6, $l12);
} while (false);
do {
$t13 = $l5;
if ($t13) { break 1; }
F7::run($l3);
} while (false);
__storeI64(0 + 433104, $l11);
__storeI32(0 + 433088, $l0);
} while (false);
$l0 = ($l0 + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l0 + 24, $l1);
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l8);
__storeI64($l0, $l9);
$l10 = __add64($l10, 1);
__storeI64(0 + 433096, $l10);
do {
$t14 = __loadI328U(0 + 435160);
$t15 = $t14;
if ($t15) { break 1; }
__storeI328(0 + 435160, 1);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l10 === 0);
if ($t16) { break 2; }
$l10 = __add64($l10, -1);
__storeI64(0 + 433096, $l10);
$t17 = __loadI32(0 + 433088);
$t18 = __loadI64(0 + 433104);
$l0 = (((($t18 === 0)) ? 433112 : $t17) + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t19 = __loadI64($l0);
$l10 = $t19;
$t20 = __loadI64($l0 + 8);
$l4 = $t20;
$t21 = __loadI64($l0 + 16);
__storeI64($l2 + 24, $t21);
__storeI64($l2 + 16, $l4);
__storeI64($l2 + 8, $l10);
$t22 = __loadI32($l0 + 24);
global $__bloodpdfEngineT;
($__bloodpdfEngineT[$t22])(($l2 + 8) & 0xFFFFFFFF);
$t23 = __loadI64(0 + 433096);
$l10 = $t23;
continue 1;
}
} while (false);
do {
$t24 = __loadI32(0 + 433088);
$l0 = $t24;
$t25 = ($l0 === 0);
if ($t25) { break 1; }
F7::run($l0);
__storeI64(0 + 433104, 0);
__storeI32(0 + 433088, 0);
} while (false);
__storeI328(0 + 435160, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F26::run(309780);
throw new \RuntimeException('wasm trap: unreachable');
}
}
