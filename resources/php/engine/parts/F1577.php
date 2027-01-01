<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1577 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, 0);
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, 0);
F673::run(($l2 + 248) & 0xFFFFFFFF, $l0, $l1, 1220672);
do {
do {
$t0 = __loadI328U($l2 + 248);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l2 + 272);
__storeI64($l2 + 296, $t2);
$t3 = __loadI64($l2 + 264);
__storeI64($l2 + 288, $t3);
$t4 = __loadI64($l2 + 256);
__storeI64($l2 + 280, $t4);
F65::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
$t5 = __loadI64($l2 + 88);
$l3 = $t5;
__storeI64($l2 + 216, $l3);
$t6 = __loadI64($l2 + 80);
__storeI64($l2 + 208, $t6);
$t7 = __loadI64($l2 + 72);
__storeI64($l2 + 200, $t7);
do {
$t8 = __loadI64($l2 + 296);
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l2 + 280) & 0xFFFFFFFF);
} while (false);
F831::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 200) & 0xFFFFFFFF);
$t10 = __loadI64($l2 + 64);
$l4 = $t10;
__storeI64($l2 + 144, $l4);
$t11 = __loadI64($l2 + 56);
$l5 = $t11;
__storeI64($l2 + 136, $l5);
$t12 = __loadI32($l2 + 52);
__storeI32($l2 + 132, $t12);
$t13 = __loadI32($l2 + 48);
$l6 = $t13;
__storeI32($l2 + 128, $l6);
do {
$t14 = ($l3 < 1);
if ($t14) { break 1; }
F64::run(($l2 + 200) & 0xFFFFFFFF);
} while (false);
$l7 = 1;
do {
$l8 = (int)(($l4 < -6917529027641081856));
$t15 = ((($l8) ? ((__shru64($l4, 56)) & 31) : $l5) !== 5);
if ($t15) { break 1; }
$t16 = F21::run(($l8) ? (($l2 + 128) & 0xFFFFFFFF) : $l6, 1057811, 5);
$l7 = (int)(($t16 !== 0));
} while (false);
do {
$t17 = ($l4 < 1);
if ($t17) { break 1; }
F64::run(($l2 + 128) & 0xFFFFFFFF);
} while (false);
$t18 = ($l7 === 0);
if ($t18) { break 1; }
$l1 = 1;
break 2;
} while (false);
do {
do {
do {
$t19 = F1567::run($l0, $l1, 1220720);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 1; }
$t21 = F1575::run($l0, $l1);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 3; }
break 2;
} while (false);
$t23 = F1567::run($l0, $l1, 1243944);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 1; }
F673::run(($l2 + 96) & 0xFFFFFFFF, $l0, $l1, 1246104);
do {
do {
$t25 = __loadI328U($l2 + 96);
$t26 = $t25;
if ($t26) { break 1; }
$l4 = 0;
$l3 = 4;
$l7 = 0;
$l6 = 1050532;
break 2;
} while (false);
$t27 = __loadI64($l2 + 120);
$l4 = $t27;
$t28 = __loadI64($l2 + 112);
$l3 = $t28;
$t29 = __loadI32($l2 + 108);
$l7 = $t29;
$t30 = __loadI32($l2 + 104);
$l6 = $t30;
} while (false);
__storeI64($l2 + 184, $l3);
__storeI32($l2 + 180, $l7);
__storeI32($l2 + 176, $l6);
__storeI64($l2 + 192, $l4);
F65::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
$t31 = __loadI64($l2 + 40);
$l3 = $t31;
__storeI64($l2 + 168, $l3);
$t32 = __loadI64($l2 + 32);
__storeI64($l2 + 160, $t32);
$t33 = __loadI64($l2 + 24);
__storeI64($l2 + 152, $t33);
do {
$t34 = ($l4 < 1);
if ($t34) { break 1; }
F64::run(($l2 + 176) & 0xFFFFFFFF);
} while (false);
F831::run($l2, ($l2 + 152) & 0xFFFFFFFF);
$t35 = __loadI64($l2 + 16);
$l4 = $t35;
__storeI64($l2 + 240, $l4);
$t36 = __loadI64($l2 + 8);
$l5 = $t36;
__storeI64($l2 + 232, $l5);
$t37 = __loadI64($l2);
__storeI64($l2 + 224, $t37);
do {
$t38 = ($l3 < 1);
if ($t38) { break 1; }
F64::run(($l2 + 152) & 0xFFFFFFFF);
} while (false);
do {
do {
$t39 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) !== 0);
if ($t39) { break 1; }
$t40 = ($l4 < 1);
if ($t40) { break 2; }
F64::run(($l2 + 224) & 0xFFFFFFFF);
break 2;
} while (false);
$t41 = F386::run(1220888, ($l2 + 224) & 0xFFFFFFFF);
$l7 = $t41;
do {
$t42 = ($l4 < 1);
if ($t42) { break 1; }
F64::run(($l2 + 224) & 0xFFFFFFFF);
} while (false);
$t43 = (($l7 & 1) === 0);
if ($t43) { break 2; }
} while (false);
$t44 = F1575::run($l0, $l1);
$t45 = (($t44 & 1) === 0);
if ($t45) { break 2; }
} while (false);
$l1 = 0;
break 2;
} while (false);
$t46 = F1334::run($l0, $l1, 1220696);
$l1 = $t46 ^ 1;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 304) & 0xFFFFFFFF;
return $l1;
}
}
