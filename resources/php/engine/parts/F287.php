<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F287 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI32(0 + 437384);
$l4 = $t0;
$t1 = __loadI64(0 + 435720);
$l5 = $t1;
F51::run(($l3 + 8) & 0xFFFFFFFF, (int)(($l4 === 0)), $l5);
$t2 = __loadI64(0 + 437088);
$l6 = $t2;
__storeI64($l3, $l6);
do {
$t3 = ($l6 === 0);
if ($t3) { break 1; }
__storeI64(0 + 437088, 0);
} while (false);
do {
do {
do {
do {
$t4 = (__s32($l2) < __s32(0));
if ($t4) { break 1; }
$l6 = $l2;
$t5 = !__ltu64((__add64($l1, $l6)), 4294967296);
if ($t5) { break 1; }
do {
$t6 = $l1;
if ($t6) { break 1; }
$t7 = $l2;
if ($t7) { break 3; }
} while (false);
F288::run(($l3 + 496) & 0xFFFFFFFF, $l0);
$l2 = 4294967295;
$t8 = __loadI328U($l3 + 496);
$t9 = ($t8 === 0);
if ($t9) { break 4; }
$l7 = ((($l3 + 496) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 184) & 0xFFFFFFFF, $l7, 312);
__storeI64($l3 + 952, 0);
F289::run(($l3 + 816) & 0xFFFFFFFF, $l1, $l6, ($l3 + 952) & 0xFFFFFFFF, 0, 128);
$l8 = ((($l3 + 816) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
do {
do {
$t10 = __loadI328U($l3 + 816);
$t11 = $t10;
if ($t11) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 896) & 0xFFFFFFFF, $l8, 56);
$t12 = __loadI64($l3 + 952);
F290::run(($l3 + 816) & 0xFFFFFFFF, $l1, $l6, $t12);
$l1 = ($l3 + 111) & 0xFFFFFFFF;
$t13 = __loadI328U($l3 + 816);
$t14 = $t13;
if ($t14) { break 2; }
__copy($__bloodpdfEngineM, $l1, ($l3 + 896) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, ($l3 + 816) & 0xFFFFFFFF, $l1, 56);
F291::run(($l3 + 104) & 0xFFFFFFFF, ($l3 + 816) & 0xFFFFFFFF);
do {
$t15 = __loadI328U($l3 + 816);
$t16 = ($t15 < 2);
if ($t16) { break 1; }
F292::run(($l3 + 816) & 0xFFFFFFFF);
} while (false);
$t17 = __loadI64($l3 + 128);
$l9 = $t17;
$t18 = __loadI64($l3 + 112);
$l6 = $t18;
$t19 = __loadI32($l3 + 104);
$l1 = $t19;
$l6 = ($l1) ? ((__ltu64($l9, $l6)) ? $l9 : $l6) : $l6;
$t20 = __loadI64($l3 + 120);
$l9 = $t20;
do {
$t21 = __loadI64($l3 + 480);
$t22 = ($t21 === 0);
if ($t22) { break 1; }
$t23 = __loadI6432U($l3 + 464);
F70::run($t23);
} while (false);
__storeI64($l3 + 480, $l9);
__storeI32($l3 + 464, $l1);
__storeI64($l3 + 472, $l6);
F293::run($l0, ($l3 + 184) & 0xFFFFFFFF);
$l2 = ($l6 & 0xFFFFFFFF);
break 6;
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 111) & 0xFFFFFFFF, $l8, 72);
break 4;
} while (false);
__copy($__bloodpdfEngineM, $l1, ($l3 + 824) & 0xFFFFFFFF, 72);
$t24 = __loadI328U($l3 + 896);
$t25 = ($t24 < 2);
if ($t25) { break 3; }
F292::run(($l3 + 896) & 0xFFFFFFFF);
break 3;
} while (false);
F45::run(1856425150, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1856425150, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 816) & 0xFFFFFFFF, ($l3 + 111) & 0xFFFFFFFF, 72);
F294::run($l7);
F295::run(($l3 + 816) & 0xFFFFFFFF);
} while (false);
do {
$t26 = __loadI32(0 + 437384);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
do {
do {
$t28 = __loadI32(0 + 435712);
$t29 = $t28;
if ($t29) { break 1; }
__storeI64(0 + 435720, $l5);
break 2;
} while (false);
F49::run($l5);
} while (false);
$t30 = $l4;
if ($t30) { break 1; }
F50::run();
} while (false);
$t31 = __loadI32($l3 + 8);
F52::run($t31);
do {
$t32 = __loadI64(0 + 437088);
$t33 = __loadI64($l3);
$l0 = $t33;
$t34 = ($t32 === $l0);
if ($t34) { break 1; }
__storeI64(0 + 437088, $l0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 960) & 0xFFFFFFFF;
return $l2;
}
}
