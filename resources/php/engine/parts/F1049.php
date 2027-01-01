<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1049 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 336, 0);
__storeI328($l7 + 351, 0);
__storeI64($l7 + 328, 0);
__storeF64($l7 + 320, $l5);
__storeF64($l7 + 312, $l6);
__fill($__bloodpdfEngineM, ((($l7 + 264) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 0, 40);
__storeI64($l7 + 288, 4607182418800017408);
__storeI64($l7 + 264, 4607182418800017408);
__storeI64($l7 + 240, 0);
__storeI64($l7 + 248, 0);
__storeI64($l7 + 256, 0);
$l8 = (__ltu64($l2, $l3)) ? $l3 : $l2;
$l4 = (__ltu64($l3, $l4)) ? $l4 : $l3;
$l9 = ((($l7 + 144) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l10 = ((($l7 + 48) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l11 = ((($l7 + 80) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l12 = ((($l7 + 112) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l3 === $l4);
if ($t0) { break 1; }
$t1 = ($l3 !== $l8);
if ($t1) { break 2; }
F48::run(1726564150, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t2 = __loadI64($l7 + 256);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI6432U($l7 + 240);
F85::run($t4);
} while (false);
$l13 = 0.0;
$t5 = __loadI328U($l7 + 351);
$t6 = $t5;
if ($t6) { break 2; }
$l14 = 0.0;
break 3;
} while (false);
$l15 = ($l3 & 0xFFFFFFFF);
$l16 = 8;
$l2 = __add64($l3, 1);
$l3 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l17 = ($l1 + (__mul32($l15, 624))) & 0xFFFFFFFF;
$t7 = __loadI328U($l17);
$t8 = ($t7 + 4294967294) & 0xFFFFFFFF;
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 4; } elseif ($t8 === 2) { continue 17; } elseif ($t8 === 3) { continue 17; } elseif ($t8 === 4) { continue 17; } elseif ($t8 === 5) { continue 17; } elseif ($t8 === 6) { continue 17; } elseif ($t8 === 7) { continue 17; } elseif ($t8 === 8) { continue 17; } elseif ($t8 === 9) { break 5; } elseif ($t8 === 10) { continue 17; } elseif ($t8 === 11) { continue 17; } elseif ($t8 === 12) { continue 17; } elseif ($t8 === 13) { break 7; } elseif ($t8 === 14) { break 8; } elseif ($t8 === 15) { break 9; } elseif ($t8 === 16) { break 10; } elseif ($t8 === 17) { break 7; } elseif ($t8 === 18) { break 7; } elseif ($t8 === 19) { break 7; } elseif ($t8 === 20) { break 1; } elseif ($t8 === 21) { break 1; } elseif ($t8 === 22) { break 2; } elseif ($t8 === 23) { break 11; } elseif ($t8 === 24) { break 6; } else { continue 17; }
} while (false);
$t9 = __loadF64($l17 + 48);
$l13 = $t9;
$t10 = __loadF64($l17 + 8);
$l14 = $t10;
$t11 = __loadF64($l17 + 24);
$l18 = $t11;
$t12 = F157::run($l14, $l18);
$l19 = $t12;
$t13 = __loadF64($l17 + 32);
$l20 = $t13;
$t14 = __loadF64($l17 + 16);
$l21 = $t14;
__storeF64($l7 + 232, \abs(($l20 - $l21)));
__storeF64($l7 + 224, \abs(($l18 - $l14)));
$t15 = F157::run($l21, $l20);
__storeF64($l7 + 216, $t15);
__storeF64($l7 + 208, $l19);
F1979::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l7 + 208) & 0xFFFFFFFF, $l13 + (4.0));
break 15;
} while (false);
$t16 = __loadF64($l17 + 576);
$l18 = $t16 + (4.0);
$t17 = __loadI32($l17 + 528);
$l15 = $t17;
$t18 = __loadI64($l17 + 536);
$l3 = $t18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l3 === 0);
if ($t19) { break 15; }
$t20 = __loadF64((($l15 + 16) & 0xFFFFFFFF));
$l13 = $t20;
$t21 = __loadF64((($l15 + 8) & 0xFFFFFFFF));
$l14 = $t21;
do {
do {
do {
do {
$t22 = __loadI328U($l15);
$t23 = $t22;
if ($t23 === 0) { break 1; } elseif ($t23 === 1) { break 1; } elseif ($t23 === 2) { break 2; } elseif ($t23 === 3) { break 4; } else { break 1; }
} while (false);
__storeF64($l7 + 152, $l13);
__storeF64($l7 + 144, $l14);
$l16 = ($l7 + 144) & 0xFFFFFFFF;
$l17 = $l9;
break 2;
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeF64($l7 + 120, $l13);
__storeF64($l7 + 112, $l14);
$t24 = __loadF64((($l15 + 40) & 0xFFFFFFFF));
$l13 = $t24;
$t25 = __loadF64((($l15 + 48) & 0xFFFFFFFF));
$l14 = $t25;
$t26 = __loadF64((($l15 + 24) & 0xFFFFFFFF));
$l19 = $t26;
$t27 = __loadF64((($l15 + 32) & 0xFFFFFFFF));
$l20 = $t27;
F1979::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF, $l18);
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeF64($l7 + 88, $l20);
__storeF64($l7 + 80, $l19);
F1979::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l7 + 80) & 0xFFFFFFFF, $l18);
__storeF64($l7 + 56, $l14);
__storeF64($l7 + 48, $l13);
$l16 = ($l7 + 48) & 0xFFFFFFFF;
$l17 = $l10;
} while (false);
__storeI64($l17 + 8, 0);
__storeI64($l17, 0);
F1979::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, $l16, $l18);
} while (false);
$l3 = __add64($l3, -1);
$l15 = ($l15 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t28 = F74::run(($l7 + 240) & 0xFFFFFFFF, 48, 3453128301);
__copy($__bloodpdfEngineM, $t28, ($l7 + 264) & 0xFFFFFFFF, 48);
break 13;
} while (false);
$t29 = __loadI64($l7 + 248);
$l3 = $t29;
$t30 = (((int)(($l3 === 0))) === 0);
if ($t30) { break 10; }
$l13 = 0.0;
$l20 = 1.0;
$l19 = 0.0;
$l18 = 0.0;
$l14 = 0.0;
$l21 = 1.0;
break 11;
} while (false);
F1397::run($l7, ($l7 + 264) & 0xFFFFFFFF, ($l17 + 8) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l7 + 264) & 0xFFFFFFFF, $l7, 48);
break 11;
} while (false);
$l16 = 16;
} while (false);
F1979::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l17 + $l16) & 0xFFFFFFFF, 4.0);
break 9;
} while (false);
$t31 = __loadF64($l17 + 112);
F1979::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l17 + 8) & 0xFFFFFFFF, ($t31 * (3.0)) + (4.0));
break 8;
} while (false);
$t32 = __loadF64($l17 + 176);
F1979::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l17 + 8) & 0xFFFFFFFF, ($t32 * (3.0)) + (4.0));
break 7;
} while (false);
$t33 = __loadF64($l17 + 112);
F1979::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l17 + 8) & 0xFFFFFFFF, $t33 + (4.0));
break 6;
} while (false);
$t34 = __loadF64($l17 + 240);
$t35 = F152::run(12.0, $t34);
$l13 = $t35;
__storeF64($l7 + 200, $l13 * (2.5));
$t36 = __loadF64($l17 + 264);
__storeF64($l7 + 192, ($l13 + $l13) + $t36);
$t37 = __loadF64($l17 + 232);
__storeF64($l7 + 184, $t37 + ($l13 * (-1.5)));
$t38 = __loadF64($l17 + 224);
__storeF64($l7 + 176, $t38 - $l13);
F1979::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l7 + 176) & 0xFFFFFFFF, 4.0);
break 5;
} while (false);
$t39 = __loadF64($l7 + 336);
$t40 = F157::run(0.0, $t39 + (-8.0));
$l13 = $t40;
$t41 = __loadF64($l7 + 328);
$t42 = F157::run(0.0, $t41 + (-8.0));
$l14 = $t42;
$t43 = __loadF64($l7 + 320);
$t44 = F152::run($l5, $t43 + (8.0));
$l5 = $t44;
$t45 = __loadF64($l7 + 312);
$t46 = F152::run($l6, $t45 + (8.0));
$l6 = $t46;
} while (false);
__storeF64($l0 + 24, $l6);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l14);
__storeF64($l0, $l13);
$__bloodpdfEngineG0 = ($l7 + 352) & 0xFFFFFFFF;
return;
} while (false);
$l3 = __add64($l3, -1);
__storeI64($l7 + 248, $l3);
$t47 = __loadI32($l7 + 240);
$l15 = ($t47 + (__mul32((($l3 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t48 = __loadF64($l15 + 40);
$l13 = $t48;
$t49 = __loadF64($l15 + 32);
$l14 = $t49;
$t50 = __loadF64($l15 + 16);
$l18 = $t50;
$t51 = __loadF64($l15 + 8);
$l19 = $t51;
$t52 = __loadF64($l15 + 24);
$l20 = $t52;
$t53 = __loadF64($l15);
$l21 = $t53;
} while (false);
__storeF64($l7 + 296, $l14);
__storeF64($l7 + 272, $l19);
__storeF64($l7 + 288, $l20);
__storeF64($l7 + 264, $l21);
__storeF64($l7 + 304, $l13);
__storeF64($l7 + 280, $l18);
} while (false);
$l3 = $l2;
continue 1;
}
}
}
