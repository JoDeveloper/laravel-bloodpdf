<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1257 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l13 = 0;
$l14 = 0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
$t0 = ($l2 > 127);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 8);
$l4 = $t1;
$t2 = (((int)(($l4 === 0))) === 0);
if ($t2) { break 2; }
} while (false);
$t3 = __loadI32($l1);
$t4 = __loadI64($l1 + 8);
$t5 = __loadI64($l1 + 16);
F142::run($t3, $t4, $t5);
break 2;
} while (false);
F783::run(($l3 + 128) & 0xFFFFFFFF, $l1);
$l5 = __add64($l4, -1);
$l6 = ((($l4 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l7 = ($l3 + 24) & 0xFFFFFFFF;
$t6 = __loadI64($l0 + 16);
$l8 = $t6;
$t7 = __loadI64($l0 + 8);
$l9 = $t7;
$t8 = __loadI64($l3 + 144);
$l10 = $t8;
$t9 = __loadI64($l3 + 136);
$l11 = $t9;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = __sub64($l5, $l12);
$l1 = ($l6 - (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t10 = ($l4 === -1);
if ($t10) { break 1; }
$t11 = __ltu64($l4, $l11);
if ($t11) { break 2; }
F41::run(1855588059, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = __loadI32($l3 + 128);
F795::run($t12, $l11, $l10);
break 4;
} while (false);
$t13 = __loadI32($l3 + 128);
$l13 = $t13;
do {
$t14 = ($l10 !== 0);
if ($t14) { break 1; }
__storeI64($l3 + 152, 0);
__storeI64($l3 + 168, 0);
__storeI64($l3 + 160, $l11);
__storeI32($l3 + 152, $l13);
F788::run(($l3 + 152) & 0xFFFFFFFF, $l11, $l11, 3711176119);
__storeI64($l3 + 128, 0);
$t15 = __loadI32($l3 + 152);
$l13 = $t15;
__storeI32($l3 + 128, $l13);
$t16 = __loadI64($l3 + 168);
$l10 = $t16;
$t17 = __loadI64($l3 + 160);
$l11 = $t17;
} while (false);
$l13 = ($l13 + (__mul32($l1, 112))) & 0xFFFFFFFF;
$t18 = __loadI328U($l13);
$l14 = $t18;
__storeI328($l13, 0);
$l12 = __add64($l12, 1);
$l4 = __add64($l4, -1);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t19 = ($l14 === 0);
if ($t19) { continue 1; }
break;
}
__copy($__bloodpdfEngineM, $l7, ($l13 + 8) & 0xFFFFFFFF, 104);
$t20 = __loadI32($l0);
$l1 = $t20;
do {
$t21 = __ltu64($l9, $l8);
if ($t21) { break 1; }
F180::run($l3, $l1, $l9, $l8, 224, 3711176119);
$t22 = __loadI32($l3);
$l1 = $t22;
$t23 = __loadI64($l3 + 8);
$l8 = $t23;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 224))) & 0xFFFFFFFF;
__storeI328($l1, 0);
__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l3 + 17) & 0xFFFFFFFF, 111);
__storeI32($l1 + 112, $l2);
__fill($__bloodpdfEngineM, ($l1 + 120) & 0xFFFFFFFF, 0, 73);
$l9 = __add64($l9, 1);
__storeI64($l0 + 8, $l9);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
