<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2620 {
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
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (__ltu64($l3, $l2)) ? $l3 : $l2;
$t0 = F2696::run($l1, $l2, $l5);
$l3 = $t0;
F97::run(($l4 + 24) & 0xFFFFFFFF, __add64($l2, 16));
do {
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = __ltu64($l2, $l3);
if ($t2) { break 2; }
F214::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l3);
} while (false);
F189::run(($l4 + 24) & 0xFFFFFFFF, 1276320);
$l3 = __add64($l3, 1);
$l3 = (__ltu64($l3, $l5)) ? $l5 : $l3;
$l6 = 64;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
$t3 = !__ltu64($l3, $l2);
if ($t3) { break 1; }
$t4 = F2699::run($l1, $l2, $l3);
$l5 = $t4;
$t5 = ($l2 !== $l5);
if ($t5) { break 2; }
F214::run(($l4 + 24) & 0xFFFFFFFF, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l2, $l3));
} while (false);
$l2 = 0;
$t6 = __loadI32($l4 + 24);
$l7 = $t6;
$t7 = __loadI64($l4 + 40);
$l3 = $t7;
$t8 = __loadI64($l4 + 32);
$l5 = $t8;
$t9 = ($l5 === 0);
if ($t9) { break 2; }
$l2 = $l3;
$l1 = $l7;
break 3;
} while (false);
$l8 = (__ltu64($l6, (__sub64($l2, $l5)))) ? (__add64($l5, $l6)) : $l2;
$t10 = __ltu64($l8, $l5);
if ($t10) { break 3; }
$t11 = __ltu64($l2, $l8);
if ($t11) { break 3; }
$l7 = ($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = __sub64($l8, $l5);
F2591::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l9);
do {
$t12 = __loadI64($l4 + 8);
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
$t14 = __ltu64($l8, $l3);
if ($t14) { break 5; }
F214::run(($l4 + 24) & 0xFFFFFFFF, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l8, $l3));
$l6 = $l6 << ((((int)(__ltu64($l6, 65536)))) & 63);
$l3 = $l8;
continue 8;
} while (false);
do {
$t15 = __loadI64($l4 + 16);
$l10 = $t15;
$l11 = (__ltu64($l10, $l9)) ? $l10 : $l9;
$t16 = F2696::run($l7, $l9, $l11);
$l12 = $t16;
$l13 = __add64($l12, $l5);
$t17 = !__ltu64($l3, $l13);
if ($t17) { break 1; }
$t18 = __ltu64($l2, $l13);
if ($t18) { break 6; }
F214::run(($l4 + 24) & 0xFFFFFFFF, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l13, $l3));
} while (false);
$t19 = !__ltu64($l8, $l2);
if ($t19) { break 6; }
$t20 = __ltu64($l10, $l9);
if ($t20) { break 6; }
$t21 = ($l12 === 0);
if ($t21) { break 6; }
$l6 = $l6 << ((((int)(__ltu64($l6, 65536)))) & 63);
$l3 = $l13;
continue 7;
} while (false);
$l1 = 0;
$t22 = ($l3 === 0);
if ($t22) { break 1; }
F85::run($l7);
} while (false);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l5);
__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(189348183, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189348183, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189348183, 140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F189::run(($l4 + 24) & 0xFFFFFFFF, 1276320);
$l3 = __add64($l12, 1);
$l3 = __add64(((__ltu64($l3, $l11)) ? $l11 : $l3), $l5);
$l6 = (__ltu64($l12, 256)) ? 64 : 256;
continue 1;
}
} while (false);
F48::run(189348183, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
