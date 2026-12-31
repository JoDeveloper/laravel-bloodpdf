<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2089 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l7 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F2131::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
$l3 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = ((($l7 + 8) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
do {
do {
$t0 = __loadI328U($l7 + 8);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 16);
$l5 = $t2;
__storeI64($l7 + 104, $l5);
$t3 = __loadI64($l1 + 8);
$l4 = $t3;
__storeI64($l7 + 96, $l4);
$t4 = __loadI64($l1);
$l2 = $t4;
__storeI64($l7 + 88, $l2);
__storeI328($l0, 0);
__storeI64($l3, $l2);
__storeI64($l3 + 8, $l4);
__storeI64($l3 + 16, $l5);
break 2;
} while (false);
$t5 = __loadI64($l1 + 24);
__storeI64($l7 + 184, $t5);
$t6 = __loadI64($l1 + 16);
__storeI64($l7 + 176, $t6);
$t7 = __loadI64($l1 + 8);
__storeI64($l7 + 168, $t7);
$t8 = __loadI64($l1);
__storeI64($l7 + 160, $t8);
$t9 = __loadI64($l7 + 64);
$l5 = $t9;
__storeI64($l7 + 152, $l5);
$t10 = __loadI64($l7 + 56);
__storeI64($l7 + 144, $t10);
$t11 = __loadI64($l7 + 48);
__storeI64($l7 + 136, $t11);
$t12 = __loadI64($l7 + 72);
$l4 = $t12;
do {
do {
do {
do {
do {
do {
$t13 = __loadI328U($l7 + 80);
$l1 = $t13;
$t14 = ($l1 + 4294967285) & 0xFFFFFFFF;
if ($t14 === 0) { break 2; } elseif ($t14 === 1) { break 3; } elseif ($t14 === 2) { break 1; } else { break 3; }
} while (false);
$t15 = ($l5 < 1);
if ($t15) { break 4; }
break 3;
} while (false);
$t16 = ($l5 >= 1);
if ($t16) { break 2; }
break 3;
} while (false);
$t17 = __loadI64($l7 + 152);
__storeI64($l7 + 128, $t17);
$t18 = __loadI64($l7 + 144);
__storeI64($l7 + 120, $t18);
$t19 = __loadI64($l7 + 136);
__storeI64($l7 + 112, $t19);
break 3;
} while (false);
F61::run(($l7 + 136) & 0xFFFFFFFF);
} while (false);
$t20 = __loadI64($l6 + 16);
$l5 = $t20;
__storeI64($l7 + 128, $l5);
$t21 = __loadI64($l6 + 8);
__storeI64($l7 + 120, $t21);
$t22 = __loadI64($l6);
__storeI64($l7 + 112, $t22);
do {
$t23 = ($l5 > 0);
if ($t23) { break 1; }
$t24 = ($l5 !== -5764607523034234880);
if ($t24) { break 2; }
} while (false);
F179::run(($l7 + 112) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 64, $l4);
$t25 = __loadI64($l7 + 160);
__storeI64($l3, $t25);
$t26 = __loadI64($l7 + 168);
__storeI64($l3 + 8, $t26);
$t27 = __loadI64($l7 + 176);
__storeI64($l3 + 16, $t27);
$t28 = __loadI64($l7 + 184);
__storeI64($l3 + 24, $t28);
$t29 = __loadI64($l7 + 112);
__storeI64($l0 + 40, $t29);
$t30 = __loadI64($l7 + 120);
__storeI64($l0 + 48, $t30);
$t31 = __loadI64($l7 + 128);
__storeI64($l0 + 56, $t31);
__storeI328($l0 + 72, $l1);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 192) & 0xFFFFFFFF;
}
}
