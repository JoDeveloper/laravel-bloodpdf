<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1761 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l9 = ($__bloodpdfEngineG0 - 720) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
$t0 = __loadF64($l1);
$l10 = $t0;
$t1 = ($l10 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadI328U($l1 + 12);
$l11 = $t2;
$t3 = ($l11 < 2);
if ($t3) { break 1; }
$t4 = __loadI328U($l1 + 11);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
do {
$t6 = ($l11 !== 2);
if ($t6) { break 1; }
F1759::run($l0, $l1, $l2, $l5, $l6, $l7, $l8, 1);
break 2;
} while (false);
$l12 = ($l9 + 176) & 0xFFFFFFFF;
F138::run(($l9 + 112) & 0xFFFFFFFF, 0, 0, 0, 56, 5, 0, 1957459451);
$t7 = __loadI64($l9 + 128);
$l13 = $t7;
$t8 = __loadI32($l9 + 112);
$l14 = $t8;
__storeI328($l14, 0);
$l15 = ($l2 + 24) & 0xFFFFFFFF;
$t9 = __loadF64($l2);
$l16 = $t9;
$t10 = __loadF64($l2 + 8);
$l17 = $t10;
$l18 = 56;
$l2 = $l14;
$l19 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeF64($l2 + 16, $l17);
__storeF64($l2 + 8, $l16);
$t11 = ($l19 === 4);
if ($t11) { break 2; }
$t12 = __loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
$l16 = $t12;
$t13 = __loadF64($l15);
$l17 = $t13;
do {
$t14 = __ltu64($l19, $l13);
if ($t14) { break 1; }
F68::run(($l9 + 96) & 0xFFFFFFFF, $l14, $l19, $l13, 56, 1957459451);
$t15 = __loadI32($l9 + 96);
$l14 = $t15;
$t16 = __loadI64($l9 + 104);
$l13 = $t16;
} while (false);
$l2 = ($l19 & 0xFFFFFFFF);
__storeI328((($l14 + $l18) & 0xFFFFFFFF), 1);
$l19 = __add64($l19, 1);
$l15 = ($l15 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 56) & 0xFFFFFFFF;
$l2 = ($l14 + (__mul32($l2, 56))) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t17 = __ltu64(4, $l13);
if ($t17) { break 1; }
F68::run(($l9 + 80) & 0xFFFFFFFF, $l14, 4, $l13, 56, 1957459451);
$t18 = __loadI32($l9 + 80);
$l14 = $t18;
$t19 = __loadI64($l9 + 88);
$l13 = $t19;
} while (false);
__storeI328((($l14 + 224) & 0xFFFFFFFF), 3);
$t20 = __loadI32($l0);
$l2 = $t20;
do {
$t21 = __loadI64($l0 + 8);
$l19 = $t21;
$t22 = __loadI64($l0 + 16);
$l20 = $t22;
$t23 = __ltu64($l19, $l20);
if ($t23) { break 1; }
F68::run(($l9 + 64) & 0xFFFFFFFF, $l2, $l19, $l20, 584, 1957459451);
$t24 = __loadI32($l9 + 64);
$l2 = $t24;
$t25 = __loadI64($l9 + 72);
$l20 = $t25;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l20);
__storeI32($l0, $l2);
} while (false);
__storeI328((($l2 + (__mul32((($l19 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
do {
$l21 = __add64($l19, 1);
$t26 = __ltu64($l21, $l20);
if ($t26) { break 1; }
F68::run(($l9 + 48) & 0xFFFFFFFF, $l2, $l21, $l20, 584, 1957459451);
$t27 = __loadI32($l9 + 48);
$l2 = $t27;
$t28 = __loadI64($l9 + 56);
$l20 = $t28;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l20);
__storeI32($l0, $l2);
} while (false);
$l2 = ($l2 + (__mul32((($l21 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l2 + 32, 0);
__storeI64($l2 + 24, $l13);
__storeI64($l2 + 16, 5);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l14);
__storeI328($l2, 13);
$l13 = __add64($l19, 2);
__storeI64($l0 + 8, $l13);
do {
do {
$t29 = __loadF64($l3 + 16);
$l16 = $t29;
$t30 = (((int)(($l16 > $l10))) === 0);
if ($t30) { break 1; }
$t31 = __loadF64($l3 + 24);
$l17 = $t31;
$t32 = (((int)(($l17 > $l10))) === 0);
if ($t32) { break 1; }
__storeF64($l9 + 168, $l17 - $l10);
__storeF64($l9 + 160, $l16 - $l10);
$l8 = $l10 * (0.5);
$t33 = __loadF64($l3 + 8);
__storeF64($l9 + 152, $l8 + $t33);
$t34 = __loadF64($l3);
__storeF64($l9 + 144, $l8 + $t34);
F1762::run($l12, $l4, $l8);
__storeI328($l9 + 256, $l11);
__storeF64($l9 + 248, $l10);
__storeI328($l9 + 136, 16);
$t35 = __loadI32($l1 + 8);
__storeI32($l9 + 240, $t35);
$t36 = __loadI32($l0);
$l15 = $t36;
do {
$t37 = __loadI64($l0 + 16);
$l20 = $t37;
$t38 = __ltu64($l13, $l20);
if ($t38) { break 1; }
F68::run(($l9 + 16) & 0xFFFFFFFF, $l15, $l13, $l20, 584, 1957459451);
$t39 = __loadI32($l9 + 16);
$l15 = $t39;
$t40 = __loadI64($l9 + 24);
$l20 = $t40;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l20);
__storeI32($l0, $l15);
} while (false);
__copy($__bloodpdfEngineM, ($l15 + (__mul32((($l13 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF, ($l9 + 136) & 0xFFFFFFFF, 584);
break 2;
} while (false);
$t41 = __loadI32($l0);
$l15 = $t41;
do {
$t42 = __loadI64($l0 + 16);
$l20 = $t42;
$t43 = __ltu64($l13, $l20);
if ($t43) { break 1; }
F68::run(($l9 + 32) & 0xFFFFFFFF, $l15, $l13, $l20, 584, 1957459451);
$t44 = __loadI32($l9 + 32);
$l15 = $t44;
$t45 = __loadI64($l9 + 40);
$l20 = $t45;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l20);
__storeI32($l0, $l15);
} while (false);
$l2 = ($l15 + (__mul32((($l13 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t46 = __loadI32($l1 + 8);
__storeI32($l2 + 40, $t46);
__storeI328($l2 + 56, $l11);
__storeF64($l2 + 48, $l10);
__storeF64($l2 + 32, $l8);
__storeF64($l2 + 24, $l7);
__storeF64($l2 + 16, $l6);
__storeF64($l2 + 8, $l5);
__storeI328($l2, 20);
} while (false);
do {
$l13 = __add64($l19, 3);
$t47 = __ltu64($l13, $l20);
if ($t47) { break 1; }
F68::run($l9, $l15, $l13, $l20, 584, 1957459451);
$t48 = __loadI32($l9);
$l15 = $t48;
$t49 = __loadI64($l9 + 8);
$l20 = $t49;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l20);
__storeI32($l0, $l15);
} while (false);
__storeI328((($l15 + (__mul32((($l13 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
__storeI64($l0 + 8, __add64($l19, 4));
} while (false);
$__bloodpdfEngineG0 = ($l9 + 720) & 0xFFFFFFFF;
}
}
