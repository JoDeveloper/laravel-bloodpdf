<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1863 {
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
$l2 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1861::run(($l2 + 248) & 0xFFFFFFFF, $l0, $l1, 1224928);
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
F65::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
$t5 = __loadI64($l2 + 64);
$l3 = $t5;
__storeI64($l2 + 160, $l3);
$t6 = __loadI64($l2 + 56);
$l4 = $t6;
__storeI64($l2 + 152, $l4);
$t7 = __loadI64($l2 + 48);
__storeI64($l2 + 144, $t7);
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4;
do {
$t8 = ($l3 < 1);
if ($t8) { break 1; }
F64::run(($l2 + 144) & 0xFFFFFFFF);
} while (false);
do {
$t9 = (((int)(($l4 === 0))) === 0);
if ($t9) { break 1; }
$l5 = 0;
$t10 = __loadI64($l2 + 296);
$t11 = ($t10 < 1);
if ($t11) { break 3; }
F64::run(($l2 + 280) & 0xFFFFFFFF);
break 3;
} while (false);
F880::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
do {
$t12 = __loadI64($l2 + 296);
$t13 = ($t12 < 1);
if ($t13) { break 1; }
F64::run(($l2 + 280) & 0xFFFFFFFF);
} while (false);
$t14 = __loadI32($l2 + 96);
$l6 = $t14;
$l5 = ($l6 + 4294967272) & 0xFFFFFFFF;
$l3 = -1;
$t15 = __loadI64($l2 + 112);
$l7 = $t15;
$t16 = __loadI64($l2 + 104);
$l4 = $t16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = __add64($l3, 1);
$t17 = ($l4 === $l3);
if ($t17) { break 2; }
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$t18 = F386::run(1225000, $l5);
$t19 = $t18 & 1;
if ($t19) { continue 1; }
break;
}
F347::run($l6, $l4, $l7);
$l5 = 0;
break 3;
} while (false);
F347::run($l6, $l4, $l7);
} while (false);
F1861::run(($l2 + 216) & 0xFFFFFFFF, $l0, $l1, 1224808);
do {
$t20 = __loadI328U($l2 + 216);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
$t22 = __loadI64($l2 + 240);
__storeI64($l2 + 208, $t22);
$t23 = __loadI64($l2 + 232);
__storeI64($l2 + 200, $t23);
$t24 = __loadI64($l2 + 224);
__storeI64($l2 + 192, $t24);
F1207::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 192) & 0xFFFFFFFF, 44);
do {
$t25 = __loadI64($l2 + 208);
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F64::run(($l2 + 192) & 0xFFFFFFFF);
} while (false);
$l7 = -1;
$t27 = __loadI64($l2 + 88);
$l8 = $t27;
$t28 = __loadI64($l2 + 80);
$l9 = $t28;
$t29 = __loadI32($l2 + 72);
$l6 = $t29;
$l5 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = __add64($l7, 1);
$t30 = ($l9 === $l7);
if ($t30) { break 2; }
F65::run(($l2 + 24) & 0xFFFFFFFF, $l5);
$t31 = __loadI64($l2 + 40);
$l10 = $t31;
__storeI64($l2 + 136, $l10);
$t32 = __loadI64($l2 + 32);
__storeI64($l2 + 128, $t32);
$t33 = __loadI64($l2 + 24);
__storeI64($l2 + 120, $t33);
F1706::run($l2, ($l2 + 120) & 0xFFFFFFFF);
$t34 = __loadI64($l2 + 16);
$l3 = $t34;
$t35 = __loadI64($l2 + 8);
$l4 = $t35;
$t36 = __loadI32($l2);
$l1 = $t36;
do {
$t37 = ($l10 < 1);
if ($t37) { break 1; }
F64::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 172, 0);
__storeI32($l2 + 168, $l1);
__storeI64($l2 + 184, $l3);
__storeI64($l2 + 176, $l4);
do {
do {
$l0 = (int)(($l3 < -6917529027641081856));
$t38 = ((($l0) ? ((__shru64($l3, 56)) & 31) : $l4) !== 2);
if ($t38) { break 1; }
$t39 = __loadI3216U((($l0) ? (($l2 + 168) & 0xFFFFFFFF) : $l1));
$t40 = ($t39 !== 28261);
if ($t40) { break 1; }
$t41 = ($l3 < 1);
if ($t41) { break 2; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
break 2;
} while (false);
$t42 = F66::run(($l2 + 168) & 0xFFFFFFFF, 1225024);
$l1 = $t42;
do {
$t43 = ($l3 < 1);
if ($t43) { break 1; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$t44 = (($l1 & 1) === 0);
if ($t44) { continue 2; }
} while (false);
break;
}
F347::run($l6, $l9, $l8);
break 2;
} while (false);
F347::run($l6, $l9, $l8);
$l5 = 0;
break 2;
} while (false);
$l5 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 304) & 0xFFFFFFFF;
return $l5;
}
}
