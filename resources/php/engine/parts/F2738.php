<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2738 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = __loadI328U($l1);
$l7 = $t0;
do {
do {
do {
$t1 = $l5 & 1;
if ($t1) { break 1; }
F2742::run(($l6 + 64) & 0xFFFFFFFF, $l1, $l2, $l3, $l2, $l4);
$t2 = __loadI64($l6 + 80);
$l3 = $t2;
$t3 = __loadI64($l6 + 72);
$l4 = $t3;
do {
$t4 = __loadI328U($l6 + 64);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
F2739::run(($l6 + 48) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 0, 0);
$t6 = __loadI64($l6 + 56);
$l8 = $t6;
$t7 = __loadI64($l6 + 48);
$l2 = $t7;
break 4;
} while (false);
$l8 = 0;
$t8 = __loadI328U($l6 + 88);
$t9 = (($t8 & 1) === 0);
if ($t9) { break 2; }
} while (false);
$l8 = __add64($l3, 1);
F2742::run(($l6 + 64) & 0xFFFFFFFF, $l1, $l2, $l8, $l2, $l4);
$t10 = __loadI64($l6 + 80);
$l3 = $t10;
$l8 = __sub64($l8, $l3);
$t11 = __loadI64($l6 + 72);
$l4 = $t11;
$t12 = __loadI328U($l6 + 64);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
F2739::run($l6, $l1, $l2, $l3, $l4, $l8, 1);
$t14 = __loadI64($l6 + 8);
$l8 = $t14;
$t15 = __loadI64($l6);
$l2 = $t15;
break 2;
} while (false);
do {
$t16 = !__ltu64($l3, $l2);
if ($t16) { break 1; }
F2741::run(($l6 + 32) & 0xFFFFFFFF, $l1, $l2, $l3, $l8);
$t17 = __loadI64($l6 + 40);
$l8 = $t17;
$t18 = __loadI64($l6 + 32);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$l2 = 1;
break 2;
} while (false);
F2607::run(($l6 + 16) & 0xFFFFFFFF, $l1, $l2, $l4, $l8, (($l7 === 45)) ? (PHP_INT_MIN) : 0);
$t20 = __loadI64($l6 + 24);
$l8 = $t20;
$t21 = __loadI64($l6 + 16);
$l2 = $t21;
} while (false);
__storeI64($l0, $l2);
__storeI64($l0 + 8, $l8);
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
}
}
