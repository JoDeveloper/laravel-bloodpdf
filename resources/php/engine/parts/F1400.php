<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1400 {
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
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
F138::run(($l4 + 152) & 0xFFFFFFFF, 0, 0, 0, 56, $l2, 0, 2290726263);
$t1 = __loadI32($l4 + 152);
$l7 = $t1;
$t2 = __loadI64($l4 + 168);
$l6 = $t2;
} while (false);
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l2 === $l5);
if ($t3) { break 2; }
do {
do {
do {
do {
do {
$l9 = ($l1 + $l8) & 0xFFFFFFFF;
$t4 = __loadI328U($l9);
$t5 = $t4;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } else { break 1; }
} while (false);
$t6 = __loadF64((($l9 + 8) & 0xFFFFFFFF));
$t7 = __loadF64((($l9 + 16) & 0xFFFFFFFF));
F1235::run(($l4 + 24) & 0xFFFFFFFF, $l3, $t6, $t7);
$t8 = __loadF64($l4 + 32);
$l10 = $t8;
$t9 = __loadF64($l4 + 24);
$l11 = $t9;
do {
$t10 = __ltu64($l5, $l6);
if ($t10) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l5, $l6, 56, 2290726263);
$t11 = __loadI32($l4 + 8);
$l7 = $t11;
$t12 = __loadI64($l4 + 16);
$l6 = $t12;
} while (false);
$l9 = ($l7 + $l8) & 0xFFFFFFFF;
__storeI328($l9, 0);
__storeF64((($l9 + 16) & 0xFFFFFFFF), $l10);
__storeF64((($l9 + 8) & 0xFFFFFFFF), $l11);
break 4;
} while (false);
$t13 = __loadF64((($l9 + 8) & 0xFFFFFFFF));
$t14 = __loadF64((($l9 + 16) & 0xFFFFFFFF));
F1235::run(($l4 + 56) & 0xFFFFFFFF, $l3, $t13, $t14);
$t15 = __loadF64($l4 + 64);
$l10 = $t15;
$t16 = __loadF64($l4 + 56);
$l11 = $t16;
do {
$t17 = __ltu64($l5, $l6);
if ($t17) { break 1; }
F68::run(($l4 + 40) & 0xFFFFFFFF, $l7, $l5, $l6, 56, 2290726263);
$t18 = __loadI32($l4 + 40);
$l7 = $t18;
$t19 = __loadI64($l4 + 48);
$l6 = $t19;
} while (false);
$l9 = ($l7 + $l8) & 0xFFFFFFFF;
__storeI328($l9, 1);
__storeF64((($l9 + 16) & 0xFFFFFFFF), $l10);
__storeF64((($l9 + 8) & 0xFFFFFFFF), $l11);
break 3;
} while (false);
$t20 = __loadF64((($l9 + 8) & 0xFFFFFFFF));
$t21 = __loadF64((($l9 + 16) & 0xFFFFFFFF));
F1235::run(($l4 + 120) & 0xFFFFFFFF, $l3, $t20, $t21);
$t22 = __loadF64($l4 + 128);
$l10 = $t22;
$t23 = __loadF64($l4 + 120);
$l11 = $t23;
$t24 = __loadF64((($l9 + 24) & 0xFFFFFFFF));
$t25 = __loadF64((($l9 + 32) & 0xFFFFFFFF));
F1235::run(($l4 + 104) & 0xFFFFFFFF, $l3, $t24, $t25);
$t26 = __loadF64($l4 + 112);
$l12 = $t26;
$t27 = __loadF64($l4 + 104);
$l13 = $t27;
$t28 = __loadF64((($l9 + 40) & 0xFFFFFFFF));
$t29 = __loadF64((($l9 + 48) & 0xFFFFFFFF));
F1235::run(($l4 + 88) & 0xFFFFFFFF, $l3, $t28, $t29);
$t30 = __loadF64($l4 + 96);
$l14 = $t30;
$t31 = __loadF64($l4 + 88);
$l15 = $t31;
do {
$t32 = __ltu64($l5, $l6);
if ($t32) { break 1; }
F68::run(($l4 + 72) & 0xFFFFFFFF, $l7, $l5, $l6, 56, 2290726263);
$t33 = __loadI32($l4 + 72);
$l7 = $t33;
$t34 = __loadI64($l4 + 80);
$l6 = $t34;
} while (false);
$l9 = ($l7 + $l8) & 0xFFFFFFFF;
__storeI328($l9, 2);
__storeF64((($l9 + 48) & 0xFFFFFFFF), $l14);
__storeF64((($l9 + 40) & 0xFFFFFFFF), $l15);
__storeF64((($l9 + 32) & 0xFFFFFFFF), $l12);
__storeF64((($l9 + 24) & 0xFFFFFFFF), $l13);
__storeF64((($l9 + 16) & 0xFFFFFFFF), $l10);
__storeF64((($l9 + 8) & 0xFFFFFFFF), $l11);
break 2;
} while (false);
do {
$t35 = __ltu64($l5, $l6);
if ($t35) { break 1; }
F68::run(($l4 + 136) & 0xFFFFFFFF, $l7, $l5, $l6, 56, 2290726263);
$t36 = __loadI32($l4 + 136);
$l7 = $t36;
$t37 = __loadI64($l4 + 144);
$l6 = $t37;
} while (false);
__storeI328((($l7 + $l8) & 0xFFFFFFFF), 3);
} while (false);
$l5 = __add64($l5, 1);
$l8 = ($l8 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l7);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
}
}
