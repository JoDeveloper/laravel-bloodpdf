<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2259 {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l2 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l1 & 0xFFFFFFFF);
do {
$t0 = __loadI64($l0 + 2304);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
__storeI64($l0 + 2304, $l1);
} while (false);
$l4 = ($l0 + 1216) & 0xFFFFFFFF;
F2266::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
F624::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1344) & 0xFFFFFFFF;
F2266::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
F624::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1472) & 0xFFFFFFFF;
F2266::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
F624::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1600) & 0xFFFFFFFF;
F2266::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
F624::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1728) & 0xFFFFFFFF;
F2266::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
F624::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1856) & 0xFFFFFFFF;
F2266::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
F624::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1984) & 0xFFFFFFFF;
F2266::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
F624::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l5 = 0;
__fill($__bloodpdfEngineM, ($l2 + 240) & 0xFFFFFFFF, 0, 128);
__storeI64($l2 + 232, 0);
__storeI64($l2 + 224, 0);
__storeI64($l2 + 216, 0);
__storeI64($l2 + 192, 0);
__storeI64($l2 + 200, 0);
__storeI64($l2 + 208, 0);
__storeI64($l2 + 168, 0);
__storeI64($l2 + 176, 0);
__storeI64($l2 + 184, 0);
$l6 = ($l0 + 984) & 0xFFFFFFFF;
$l7 = ($l0 + 960) & 0xFFFFFFFF;
$l8 = ($l0 + 936) & 0xFFFFFFFF;
$l9 = ($l0 + 776) & 0xFFFFFFFF;
$t2 = __loadI32($l0 + 984);
$l10 = $t2;
$t3 = __loadI64($l0 + 992);
$l11 = $t3;
$t4 = __loadI32($l0 + 960);
$l12 = $t4;
$t5 = __loadI64($l0 + 968);
$l13 = $t5;
$t6 = __loadI32($l0 + 936);
$l14 = $t6;
$t7 = __loadI64($l0 + 944);
$l15 = $t7;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = $l5;
$t8 = ($l16 === $l3);
if ($t8) { break 2; }
F547::run($l2, $l9, $l16);
$l5 = ($l16 + 1) & 0xFFFFFFFF;
$t9 = __loadI64($l2);
$l1 = $t9;
$t10 = (($l1 & 255) !== 1);
if ($t10) { continue 1; }
$l1 = __shru64($l1, 32);
$t11 = !__ltu64($l1, $l15);
if ($t11) { break 4; }
$t12 = !__ltu64($l1, $l13);
if ($t12) { break 3; }
$l17 = ((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t13 = __loadI32((($l14 + $l17) & 0xFFFFFFFF));
$l4 = $t13;
$t14 = __loadI32((($l12 + $l17) & 0xFFFFFFFF));
$l17 = $t14;
$t15 = __loadI32($l2 + 224);
$l18 = $t15;
$t16 = __loadI64($l2 + 176);
$l1 = $t16;
$t17 = F74::run(($l2 + 216) & 0xFFFFFFFF, 4, 2502992345);
__storeI6432($t17, $l1);
$t18 = F74::run(($l2 + 192) & 0xFFFFFFFF, 4, 2502992345);
__storeI32($t18, $l17);
$l1 = __sub64($l11, $l4);
$l19 = (__ltu64($l11, $l1)) ? 0 : $l1;
$l4 = ($l10 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$l1 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l1 === 0);
if ($t19) { break 2; }
$t20 = ($l19 === 0);
if ($t20) { break 7; }
$t21 = __loadI64($l4 + 16);
$l20 = $t21;
__storeI64($l2 + 32, $l20);
$t22 = __loadI64($l4 + 8);
__storeI64($l2 + 24, $t22);
$t23 = __loadI64($l4);
__storeI64($l2 + 16, $t23);
do {
do {
$t24 = ($l20 > 0);
if ($t24) { break 1; }
$t25 = ($l20 !== -5764607523034234880);
if ($t25) { break 2; }
} while (false);
F73::run(($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t26 = F74::run(($l2 + 168) & 0xFFFFFFFF, 24, 2502992345);
$l17 = $t26;
$t27 = __loadI64($l2 + 32);
__storeI64($l17 + 16, $t27);
$t28 = __loadI64($l2 + 24);
__storeI64($l17 + 8, $t28);
$t29 = __loadI64($l2 + 16);
__storeI64($l17, $t29);
$l1 = __add64($l1, -1);
$l19 = __add64($l19, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F294::run(($l2 + 240) & 0xFFFFFFFF, $l16, $l18);
continue 1;
}
} while (false);
F624::run($l9);
__copy($__bloodpdfEngineM, $l9, ($l2 + 240) & 0xFFFFFFFF, 128);
do {
$t30 = __loadI64($l0 + 952);
$t31 = ($t30 === 0);
if ($t31) { break 1; }
F85::run($l14);
} while (false);
$t32 = __loadI64($l2 + 232);
__storeI64($l8 + 16, $t32);
$t33 = __loadI64($l2 + 224);
__storeI64($l8 + 8, $t33);
$t34 = __loadI64($l2 + 216);
__storeI64($l8, $t34);
do {
$t35 = __loadI64($l0 + 976);
$t36 = ($t35 === 0);
if ($t36) { break 1; }
F85::run($l12);
} while (false);
$t37 = __loadI64($l2 + 208);
__storeI64($l7 + 16, $t37);
$t38 = __loadI64($l2 + 200);
__storeI64($l7 + 8, $t38);
$t39 = __loadI64($l2 + 192);
__storeI64($l7, $t39);
$t40 = __loadI32($l0 + 984);
$t41 = __loadI64($l0 + 992);
$t42 = __loadI64($l0 + 1000);
F347::run($t40, $t41, $t42);
$t43 = __loadI64($l2 + 184);
__storeI64($l6 + 16, $t43);
$t44 = __loadI64($l2 + 176);
__storeI64($l6 + 8, $t44);
$t45 = __loadI64($l2 + 168);
__storeI64($l6, $t45);
$l4 = ($l0 + 2112) & 0xFFFFFFFF;
F624::run($l4);
__fill($__bloodpdfEngineM, $l4, 0, 128);
$t46 = __loadI64($l0 + 2328);
$l1 = $t46;
$t47 = ($l1 === 0);
if ($t47) { break 5; }
$t48 = __loadI64($l0 + 2336);
$t49 = ($t48 === 0);
if ($t49) { break 4; }
$t50 = __loadI32($l0 + 2320);
$l4 = $t50;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l1 === 0);
if ($t51) { break 2; }
$l1 = __add64($l1, -1);
F2267::run($l4);
$l4 = ($l4 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 2328, 0);
break 5;
} while (false);
F48::run(1251496172, 95);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1251496172, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1251496172, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l0 + 2320) & 0xFFFFFFFF;
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
} while (false);
$t52 = __loadI64($l0 + 2360);
$l20 = $t52;
$t53 = __loadI64($l0 + 2352);
$l19 = $t53;
$t54 = __loadI32($l0 + 2344);
$l17 = $t54;
$l4 = 0;
$l1 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t55 = ($l1 === 64);
if ($t55) { break 2; }
$t56 = !__ltu64($l1, $l19);
if ($t56) { break 3; }
do {
$t57 = ($l20 !== 0);
if ($t57) { break 1; }
__storeI64($l2 + 56, 0);
__storeI64($l2 + 48, $l19);
__storeI32($l2 + 44, 0);
__storeI32($l2 + 40, $l17);
F528::run(($l2 + 40) & 0xFFFFFFFF, $l19, $l19, 2502992345);
$t58 = __loadI32($l2 + 40);
$l17 = $t58;
$t59 = __loadI64($l2 + 48);
$l19 = $t59;
$t60 = __loadI64($l2 + 56);
$l20 = $t60;
__storeI64($l0 + 2360, $l20);
__storeI64($l0 + 2352, $l19);
__storeI32($l0 + 2348, 0);
__storeI32($l0 + 2344, $l17);
} while (false);
__storeI32((($l17 + $l4) & 0xFFFFFFFF), 4294967295);
$l1 = __add64($l1, 1);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F171::run(($l0 + 2368) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l2 + 368) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1251496172, 167);
throw new \RuntimeException('wasm trap: unreachable');
}
}
