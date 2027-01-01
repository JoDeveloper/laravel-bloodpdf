<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2296 {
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
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = F344::run($l1, 1235800);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 16);
$l3 = $t2;
__storeI64($l2 + 48, $l3);
$t3 = __loadI64($l1 + 8);
__storeI64($l2 + 40, $t3);
$t4 = __loadI64($l1);
__storeI64($l2 + 32, $t4);
do {
do {
$t5 = ($l3 > 0);
if ($t5) { break 1; }
$t6 = ($l3 !== -5764607523034234880);
if ($t6) { break 2; }
} while (false);
F73::run(($l2 + 32) & 0xFFFFFFFF);
$t7 = __loadI64($l2 + 48);
$l3 = $t7;
} while (false);
$t8 = __loadI64($l2 + 40);
$l4 = $t8;
$t9 = __loadI32($l2 + 36);
$l1 = $t9;
$t10 = __loadI32($l2 + 32);
$l5 = $t10;
break 2;
} while (false);
$t11 = __loadI32($l1);
$l5 = $t11;
$t12 = __loadI64($l1 + 16);
$l3 = $t12;
$t13 = __loadI64($l1 + 8);
$l6 = (int)(($l3 < -6917529027641081856));
$l7 = ($l6) ? ((__shru64($l3, 56)) & 31) : $t13;
F97::run(($l2 + 56) & 0xFFFFFFFF, $l7);
$l8 = ($l6) ? $l1 : $l5;
$l9 = ($l8 + 2) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = 0;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l4 & 0xFFFFFFFF);
$l5 = ($l9 + $l1) & 0xFFFFFFFF;
$l1 = ($l8 + $l1) & 0xFFFFFFFF;
$l3 = $l4;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t14 = !__ltu64($l3, $l7);
if ($t14) { break 1; }
$l4 = __add64($l3, 1);
do {
$t15 = __loadI328U($l1);
$l6 = $t15;
$t16 = ($l6 !== 92);
if ($t16) { break 1; }
$t17 = __ltu64($l4, $l7);
if ($t17) { break 3; }
} while (false);
do {
$l1 = $l11 & 255;
$t18 = ($l1 === 0);
if ($t18) { break 1; }
$l11 = (($l6 === $l1)) ? 0 : $l11;
continue 8;
} while (false);
$l11 = $l6;
$t19 = ($l6 === 34);
if ($t19) { continue 7; }
$l11 = $l6;
$t20 = ($l6 === 39);
if ($t20) { continue 7; }
$t21 = ($l6 !== 47);
if ($t21) { break 6; }
$t22 = !__ltu64($l4, $l7);
if ($t22) { break 6; }
$t23 = __loadI328U((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t24 = ($t23 !== 42);
if ($t24) { break 6; }
$t25 = __ltu64($l3, $l10);
if ($t25) { break 4; }
F214::run(($l2 + 56) & 0xFFFFFFFF, ($l8 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l3, $l10));
F99::run(($l2 + 56) & 0xFFFFFFFF, 32);
$l3 = __add64($l3, 2);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l4 = __add64($l3, 1);
$t26 = __ltu64($l4, $l7);
if ($t26) { break 1; }
$l10 = $l7;
continue 10;
} while (false);
do {
do {
$t27 = __loadI328U($l5);
$t28 = ($t27 !== 42);
if ($t28) { break 1; }
$t29 = __loadI328U((($l5 + 1) & 0xFFFFFFFF));
$t30 = ($t29 === 47);
if ($t30) { break 2; }
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = $l4;
continue 2;
} while (false);
break;
}
$l10 = __add64($l3, 2);
continue 8;
} while (false);
$t31 = __ltu64($l7, $l10);
if ($t31) { break 4; }
F214::run(($l2 + 56) & 0xFFFFFFFF, ($l8 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l7, $l10));
$t32 = __loadI32($l2 + 56);
$l6 = $t32;
$t33 = __loadI64($l2 + 64);
$l3 = $t33;
F642::run(($l2 + 8) & 0xFFFFFFFF, (($l3 === 0)) ? 1298624 : $l6, $l3);
$t34 = __loadI64($l2 + 24);
$l3 = $t34;
$t35 = __loadI64($l2 + 16);
$l4 = $t35;
$t36 = __loadI32($l2 + 12);
$l1 = $t36;
$t37 = __loadI32($l2 + 8);
$l5 = $t37;
$t38 = __loadI64($l2 + 72);
$t39 = ($t38 === 0);
if ($t39) { break 8; }
F85::run($l6);
break 8;
} while (false);
$l5 = ($l5 + 2) & 0xFFFFFFFF;
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l3 = __add64($l3, 2);
continue 1;
}
} while (false);
F48::run(1391325613, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1391325613, 174);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = 0;
continue 1;
}
break;
}
} while (false);
__storeI32($l0, $l5);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
