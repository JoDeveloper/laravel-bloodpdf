<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F93 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
$t0 = !__ltu64($l1, 10);
if ($t0) { break 1; }
F88::run($l0, (($l1 & 0xFFFFFFFF)) | 48);
break 2;
} while (false);
do {
$t1 = __loadI64($l0 + 8);
$l3 = $t1;
$t2 = __loadI64($l0 + 24);
$l4 = $t2;
$t3 = __ltu64($l3, $l4);
if ($t3) { break 1; }
$t4 = __ltu64((__sub64($l3, $l4)), 20);
if ($t4) { break 1; }
$t5 = __loadI32($l0);
$l5 = $t5;
do {
$t6 = __loadI64($l0 + 16);
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, $l3);
__storeI32($l2 + 24, $l5);
F1638::run(($l2 + 24) & 0xFFFFFFFF, $l3, $l3, 2607368459);
$t8 = __loadI32($l2 + 24);
$l5 = $t8;
__storeI32($l0, $l5);
$t9 = __loadI64($l2 + 32);
__storeI64($l0 + 8, $t9);
$t10 = __loadI64($l2 + 40);
__storeI64($l0 + 16, $t10);
} while (false);
$t11 = F2034::run(($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, 20, 0, $l1, 1);
__storeI64($l0 + 24, __add64($t11, $l4));
break 2;
} while (false);
$t12 = F2038::run($l1);
$l3 = $t12;
F85::run($l0, $l3);
$l6 = __add64($l3, $l4);
$t13 = __ltu64($l6, $l3);
if ($t13) { break 2; }
$t14 = __loadI64($l0 + 8);
$l7 = $t14;
$t15 = __ltu64($l7, $l6);
if ($t15) { break 2; }
do {
do {
$t16 = (((int)(($l7 === 0))) === 0);
if ($t16) { break 1; }
$l5 = 437376;
break 2;
} while (false);
$t17 = __loadI32($l0);
$l5 = $t17;
do {
$t18 = __loadI64($l0 + 16);
$t19 = ($t18 !== 0);
if ($t19) { break 1; }
__storeI64($l2, 0);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, $l7);
__storeI32($l2, $l5);
F1638::run($l2, $l7, $l7, 2607368459);
$t20 = __loadI32($l2);
$l5 = $t20;
__storeI32($l0, $l5);
$t21 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t21);
$t22 = __loadI64($l2 + 16);
__storeI64($l0 + 16, $t22);
} while (false);
$l5 = ($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
} while (false);
F2033::run($l5, $l3, 0, $l1);
__storeI64($l0 + 24, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1303684229, 69);
throw new \RuntimeException('wasm trap: unreachable');
}
}
