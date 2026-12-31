<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F306 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F307::run(($l6 + 136) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = __loadI328U($l6 + 136);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l6 + 160);
__storeI64($l6 + 184, $t2);
$t3 = __loadI64($l6 + 152);
__storeI64($l6 + 176, $t3);
$t4 = __loadI64($l6 + 144);
__storeI64($l6 + 168, $t4);
$l7 = 0;
__storeI64($l6 + 104, 0);
__storeI64($l6 + 112, 0);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 128, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t5 = __loadI64($l6 + 184);
$l8 = $t5;
$t6 = __loadI64($l6 + 176);
$l1 = (int)(($l8 < -6917529027641081856));
$l9 = ($l1) ? ((__shru64($l8, 56)) & 31) : $t6;
$t7 = !__ltu64($l7, $l9);
if ($t7) { break 1; }
$t8 = __loadI32($l6 + 168);
$l10 = ($l7 & 0xFFFFFFFF);
$l11 = ((($l1) ? (($l6 + 168) & 0xFFFFFFFF) : $t8) + $l10) & 0xFFFFFFFF;
$t9 = __loadI328U($l11);
$l1 = $t9;
$t10 = ($l1 !== 123);
if ($t10) { break 3; }
$l1 = 123;
$l8 = __add64($l7, 2);
$t11 = !__ltu64($l8, $l9);
if ($t11) { break 3; }
$l12 = __add64($l7, 7);
$t12 = __ltu64($l9, $l12);
if ($t12) { break 2; }
$t13 = __loadI328U((($l11 + 6) & 0xFFFFFFFF));
$t14 = ($t13 !== 125);
if ($t14) { break 2; }
F308::run($l6, ($l6 + 168) & 0xFFFFFFFF, $l7, $l12, 1, 179529115);
$t15 = __loadI32($l6 + 4);
__storeI32($l6 + 84, $t15);
$t16 = __loadI32($l6);
$l1 = $t16;
__storeI32($l6 + 80, $l1);
$t17 = __loadI64($l6 + 16);
$l9 = $t17;
$t18 = __loadI64($l6 + 8);
$l11 = (int)(($l9 < -6917529027641081856));
$t19 = ((($l11) ? ((__shru64($l9, 56)) & 31) : $t18) !== 7);
if ($t19) { break 2; }
$t20 = F20::run(($l11) ? (($l6 + 80) & 0xFFFFFFFF) : $l1, 262865, 7);
$t21 = $t20;
if ($t21) { break 2; }
F89::run(($l6 + 104) & 0xFFFFFFFF, $l4);
$l7 = $l12;
continue 5;
} while (false);
do {
$t22 = ($l8 < 1);
if ($t22) { break 1; }
F61::run(($l6 + 168) & 0xFFFFFFFF);
} while (false);
F309::run(($l6 + 24) & 0xFFFFFFFF, ($l6 + 104) & 0xFFFFFFFF);
$t23 = __loadI328U($l6 + 24);
$t24 = $t23;
if ($t24) { break 5; }
$t25 = __loadI64($l6 + 48);
$l7 = $t25;
$t26 = __loadI64($l6 + 40);
$l8 = $t26;
$t27 = __loadI32($l6 + 36);
$l1 = $t27;
$t28 = __loadI32($l6 + 32);
$l10 = $t28;
F118::run(($l6 + 104) & 0xFFFFFFFF);
break 7;
} while (false);
$t29 = __loadI32($l6 + 168);
$t30 = __loadI64($l6 + 184);
$l1 = (($t30 < -6917529027641081856)) ? (($l6 + 168) & 0xFFFFFFFF) : $t29;
$t31 = __loadI328U((($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t32 = ($t31 === 125);
if ($t32) { break 2; }
$t33 = __loadI328U((($l1 + $l10) & 0xFFFFFFFF));
$l1 = $t33;
} while (false);
F88::run(($l6 + 104) & 0xFFFFFFFF, $l1);
$l7 = __add64($l7, 1);
continue 2;
} while (false);
$l11 = $l2;
do {
do {
do {
do {
do {
$l8 = __add64($l7, 1);
$t34 = __loadI328U((($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t35 = ($t34 + 4294967199) & 0xFFFFFFFF;
if ($t35 === 0) { break 5; } elseif ($t35 === 1) { break 4; } elseif ($t35 === 2) { break 1; } elseif ($t35 === 3) { break 2; } else { break 3; }
} while (false);
$l11 = $l4;
break 4;
} while (false);
$l11 = $l5;
break 3;
} while (false);
$t36 = __loadI328U((($l1 + $l10) & 0xFFFFFFFF));
F88::run(($l6 + 104) & 0xFFFFFFFF, $t36);
$l7 = $l8;
continue 3;
} while (false);
$l11 = $l3;
} while (false);
F89::run(($l6 + 104) & 0xFFFFFFFF, $l11);
$l7 = __add64($l7, 3);
continue 1;
}
} while (false);
F118::run(($l6 + 104) & 0xFFFFFFFF);
$l8 = 0;
$l1 = 0;
$l10 = 309776;
$l7 = 0;
break 2;
} while (false);
$t37 = __loadI64($l4 + 16);
$l7 = $t37;
__storeI64($l6 + 72, $l7);
$t38 = __loadI64($l4 + 8);
__storeI64($l6 + 64, $t38);
$t39 = __loadI64($l4);
__storeI64($l6 + 56, $t39);
do {
do {
$t40 = ($l7 > 0);
if ($t40) { break 1; }
$t41 = ($l7 !== -5764607523034234880);
if ($t41) { break 2; }
} while (false);
F179::run(($l6 + 56) & 0xFFFFFFFF);
$t42 = __loadI64($l6 + 72);
$l7 = $t42;
} while (false);
$t43 = __loadI64($l6 + 64);
$l8 = $t43;
$t44 = __loadI32($l6 + 60);
$l1 = $t44;
$t45 = __loadI32($l6 + 56);
$l10 = $t45;
} while (false);
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, $l1);
__storeI32($l0, $l10);
$__bloodpdfEngineG0 = ($l6 + 192) & 0xFFFFFFFF;
}
}
