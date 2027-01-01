<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F387 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI32($l0 + 96);
$l5 = $t0;
__storeI64($l0 + 96, 0);
$t1 = __loadI64($l0 + 104);
$l6 = $t1;
__storeI64($l0 + 104, 0);
$t2 = __loadI64($l0 + 112);
$l7 = $t2;
__storeI64($l0 + 112, 0);
$l8 = $l6;
$l0 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l8 === 0);
if ($t3) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 176) & 0xFFFFFFFF, $l0, 64);
do {
$t4 = ($l7 !== 0);
if ($t4) { break 1; }
F388::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$t5 = __loadI64($l4 + 192);
$l9 = $t5;
__storeI64($l4 + 48, $l9);
$t6 = __loadI64($l4 + 184);
__storeI64($l4 + 40, $t6);
$t7 = __loadI64($l4 + 176);
__storeI64($l4 + 32, $t7);
do {
do {
$t8 = ($l9 > 0);
if ($t8) { break 1; }
$t9 = ($l9 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run(($l4 + 32) & 0xFFFFFFFF);
} while (false);
$t10 = __loadI64($l4 + 48);
__storeI64($l4 + 168, $t10);
$t11 = __loadI64($l4 + 40);
__storeI64($l4 + 160, $t11);
$t12 = __loadI64($l4 + 32);
__storeI64($l4 + 152, $t12);
$l10 = 0;
F290::run($l4, $l2, ($l4 + 176) & 0xFFFFFFFF, 0);
do {
do {
$t13 = __loadI328U($l4);
$t14 = $t13;
if ($t14) { break 1; }
$l11 = 0;
$l12 = 1097374;
$l9 = 0;
break 2;
} while (false);
$t15 = __loadI64($l4 + 24);
$l9 = $t15;
$t16 = __loadI64($l4 + 16);
$l11 = $t16;
$t17 = __loadI32($l4 + 12);
$l10 = $t17;
$t18 = __loadI32($l4 + 8);
$l12 = $t18;
} while (false);
__storeI32($l4 + 132, $l10);
__storeI32($l4 + 128, $l12);
__storeI64($l4 + 144, $l9);
__storeI64($l4 + 136, $l11);
do {
do {
$t19 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l11) === 0);
if ($t19) { break 1; }
__storeI64($l4 + 120, 0);
__storeI64($l4 + 112, 6);
__storeI32($l4 + 108, 0);
__storeI32($l4 + 104, 1090005);
F193::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF);
do {
$t20 = __loadI64($l4 + 168);
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F64::run(($l4 + 152) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 104) & 0xFFFFFFFF, 1093613, 3, 1085635961);
F193::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF);
do {
$t22 = __loadI64($l4 + 144);
$t23 = ($t22 < 1);
if ($t23) { break 1; }
F64::run(($l4 + 128) & 0xFFFFFFFF);
} while (false);
$t24 = F74::run($l3, 24, 1085635961);
$l10 = $t24;
$t25 = __loadI64($l4 + 120);
__storeI64($l10 + 16, $t25);
$t26 = __loadI64($l4 + 112);
__storeI64($l10 + 8, $t26);
$t27 = __loadI64($l4 + 104);
__storeI64($l10, $t27);
break 2;
} while (false);
do {
$t28 = ($l9 < 1);
if ($t28) { break 1; }
F64::run(($l4 + 128) & 0xFFFFFFFF);
} while (false);
$t29 = __loadI64($l4 + 168);
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F64::run(($l4 + 152) & 0xFFFFFFFF);
} while (false);
$l8 = __add64($l8, -1);
$l0 = ($l0 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t31 = __loadI64(0 + 1298136);
$l9 = $t31;
$l8 = $l9 & 4294967295;
__storeI64(0 + 1298136, ((($l8 === 4294967295)) ? 4294967295 : (__add64($l8, 1))) | ($l9 & -4294967296));
F389::run($l5, ($l5) ? ((($l7 === 0)) ? $l6 : 0) : $l6, $l7);
__storeI6432(0 + 1298136, $l9);
$t32 = __loadI32($l1 + 48);
$t33 = __loadI64($l1 + 56);
F286::run(($l4 + 80) & 0xFFFFFFFF, $l2, $t32, $t33);
$t34 = __loadI32($l1 + 48);
$t35 = __loadI64($l1 + 56);
$t36 = __loadI64($l1 + 64);
F390::run($t34, $t35, $t36);
__storeI64($l1 + 64, 0);
__storeI64($l1 + 56, 0);
__storeI64($l1 + 48, 0);
$t37 = __loadI64($l4 + 88);
$l8 = $t37;
$l9 = $l8;
$t38 = __loadI32($l4 + 80);
$l12 = $t38;
$l0 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l9 === 0);
if ($t39) { break 2; }
$t40 = __loadI64($l0 + 16);
__storeI64($l4 + 72, $t40);
$t41 = __loadI64($l0 + 8);
__storeI64($l4 + 64, $t41);
$t42 = __loadI64($l0);
__storeI64($l4 + 56, $t42);
$t43 = F74::run($l3, 24, 1085635961);
$l10 = $t43;
$t44 = __loadI64($l4 + 72);
__storeI64($l10 + 16, $t44);
$t45 = __loadI64($l4 + 64);
__storeI64($l10 + 8, $t45);
$t46 = __loadI64($l4 + 56);
__storeI64($l10, $t46);
$l9 = __add64($l9, -1);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t47 = __loadI64(0 + 1298136);
$l9 = $t47;
$l11 = $l9 & 4294967295;
__storeI64(0 + 1298136, ((($l11 === 4294967295)) ? 4294967295 : (__add64($l11, 1))) | ($l9 & -4294967296));
$t48 = __loadI64($l4 + 96);
$l11 = $t48;
F347::run($l12, ($l12) ? ((($l11 === 0)) ? $l8 : 0) : $l8, $l11);
__storeI6432(0 + 1298136, $l9);
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
}
}
