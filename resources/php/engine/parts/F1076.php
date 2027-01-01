<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1076 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$t0 = __loadI6416U($l3 + 20);
$t1 = __loadI6432U($l3 + 4);
$l10 = $t1;
$l11 = __add64($t0, $l10);
$l4 = (__ltu64($l11, $l4)) ? $l11 : $l4;
do {
$t2 = __loadI328U($l3 + 25);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 264);
$t5 = __loadI32($l2 + 84);
$l12 = $t5;
$t6 = !__ltu64($l12, $t4);
if ($t6) { break 1; }
$t7 = __loadI64($l2 + 40);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
do {
$t9 = __loadI32($l0 + 256);
$l12 = ($t9 + (__mul32($l12, 3128))) & 0xFFFFFFFF;
$t10 = __loadI328U((($l12 + 1488) & 0xFFFFFFFF));
$t11 = $t10;
if ($t11) { break 1; }
$t12 = __loadI328U((($l12 + 1560) & 0xFFFFFFFF));
$t13 = ($t12 === 0);
if ($t13) { break 2; }
} while (false);
F2478::run($l0, $l1, $l2, $l8, 0);
} while (false);
$l13 = 0.0;
$t14 = __loadI328U($l3 + 24);
$t15 = __loadF64($l2 + 24);
$t16 = F152::run(0.0, $l8 - $t15);
F1770::run($l0, $l1, $l2, $t14, $t16);
do {
$l4 = ($l7 & 1) ? (__sub64($l4, (((int)(($l4 !== 0)))))) : $l10;
$t17 = !__ltu64($l4, $l6);
if ($t17) { break 1; }
$t18 = __loadF64((($l5 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t18;
} while (false);
$t19 = __loadF64($l2 + 8);
$l14 = $t19;
$l8 = $l9 - $l14;
$t20 = __loadF64($l2);
$l9 = $t20;
$l13 = $l13 - $l9;
do {
do {
do {
$t21 = __loadI64($l2 + 40);
$t22 = ($t21 !== 0);
if ($t22) { break 1; }
$t23 = __loadI32($l2 + 92);
$t24 = ($t23 === 4294967295);
if ($t24) { break 2; }
} while (false);
F113::run($l0, $l2, $l13, $l8);
break 2;
} while (false);
do {
$t25 = ($l13 != (0.0));
if ($t25) { break 1; }
$t26 = ($l8 == (0.0));
if ($t26) { break 2; }
} while (false);
__storeF64($l2 + 8, $l8 + $l14);
__storeF64($l2, $l13 + $l9);
$l3 = ($l0 + 1752) & 0xFFFFFFFF;
$t27 = __loadI6416U($l2 + 100);
$l4 = $t27;
$t28 = __loadI6432U($l2 + 96);
$l6 = $t28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l4 === 0);
if ($t29) { break 2; }
F630::run($l3, $l6, $l13, $l8);
$l4 = __add64($l4, -1);
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
}
}
