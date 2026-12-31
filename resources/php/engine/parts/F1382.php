<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1382 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI64($l4);
__storeI64($l5 + 280, $t0);
$t1 = __loadI64($l4 + 8);
__storeI64($l5 + 288, $t1);
$t2 = __loadI64($l4 + 16);
$l6 = $t2;
__storeI64($l5 + 296, $l6);
$t3 = __loadI32($l0 + 3152);
$l7 = $t3;
$l8 = ($l5 + 304) & 0xFFFFFFFF;
do {
do {
$t4 = ($l6 > 0);
if ($t4) { break 1; }
$t5 = ($l6 !== -5764607523034234880);
if ($t5) { break 2; }
} while (false);
F179::run(($l5 + 280) & 0xFFFFFFFF);
} while (false);
$t6 = __loadI64($l0 + 3016);
__storeI64($l8 + 16, $t6);
$t7 = __loadI64($l0 + 3008);
__storeI64($l8 + 8, $t7);
$t8 = __loadI64($l0 + 3000);
__storeI64($l8, $t8);
F442::run($l8);
__storeI328($l0 + 3296, 0);
__storeI32($l5 + 336, $l3);
__storeI32($l5 + 332, $l2);
__storeI32($l5 + 328, $l7);
$t9 = __loadI64($l0 + 3244);
__storeI64($l5 + 340, $t9);
F166::run(($l5 + 176) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
do {
do {
$t10 = __loadI328U($l0 + 3296);
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
$t12 = __loadI32($l0 + 3168);
$l4 = $t12;
do {
$t13 = __loadI64($l0 + 3176);
$l6 = $t13;
$t14 = __loadI64($l0 + 3184);
$l9 = $t14;
$t15 = __ltu64($l6, $l9);
if ($t15) { break 1; }
F68::run(($l5 + 24) & 0xFFFFFFFF, $l4, $l6, $l9, 72, 3394356999);
$t16 = __loadI32($l5 + 24);
$l4 = $t16;
$t17 = __loadI64($l5 + 32);
$l9 = $t17;
__storeI64($l0 + 3168, 0);
__storeI64($l0 + 3184, $l9);
__storeI32($l0 + 3168, $l4);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + (__mul32((($l6 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF, ($l5 + 280) & 0xFFFFFFFF, 72);
__storeI64($l0 + 3176, __add64($l6, 1));
break 2;
} while (false);
F1935::run(($l5 + 280) & 0xFFFFFFFF);
} while (false);
do {
$t18 = __loadI64($l0 + 264);
$t19 = !__ltu64($l3, $t18);
if ($t19) { break 1; }
$l4 = ($l5 + 144) & 0xFFFFFFFF;
$t20 = __loadI32($l0 + 256);
$l8 = ($t20 + (__mul32($l3, 2936))) & 0xFFFFFFFF;
$t21 = __loadI64($l8 + 2488);
__storeI64($l4 + 16, $t21);
$t22 = __loadI64($l8 + 2472);
__storeI64($l4, $t22);
$t23 = __loadI64($l8 + 2480);
__storeI64($l4 + 8, $t23);
do {
do {
$t24 = __loadI64($l5 + 160);
$l6 = $t24;
$t25 = ($l6 > 0);
if ($t25) { break 1; }
$t26 = ($l6 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F179::run($l4);
} while (false);
__storeI32($l5 + 168, $l7);
__copy($__bloodpdfEngineM, ($l5 + 40) & 0xFFFFFFFF, ($l5 + 176) & 0xFFFFFFFF, 104);
$t27 = __loadI32($l0 + 3144);
$l4 = $t27;
do {
$t28 = __loadI64($l0 + 3152);
$l6 = $t28;
$t29 = __loadI64($l0 + 3160);
$l9 = $t29;
$t30 = __ltu64($l6, $l9);
if ($t30) { break 1; }
F68::run(($l5 + 8) & 0xFFFFFFFF, $l4, $l6, $l9, 136, 3394356999);
$t31 = __loadI32($l5 + 8);
$l4 = $t31;
$t32 = __loadI64($l5 + 16);
$l9 = $t32;
__storeI64($l0 + 3144, 0);
__storeI64($l0 + 3160, $l9);
__storeI32($l0 + 3144, $l4);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + (__mul32((($l6 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l5 + 40) & 0xFFFFFFFF, 136);
__storeI64($l0 + 3152, __add64($l6, 1));
$__bloodpdfEngineG0 = ($l5 + 352) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F41::run(1697178499, 47);
throw new \RuntimeException('wasm trap: unreachable');
}
}
