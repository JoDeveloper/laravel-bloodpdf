<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F568 {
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
$l2 = ($__bloodpdfEngineG0 - 816) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__fill($__bloodpdfEngineM, ($l2 + 696) & 0xFFFFFFFF, 0, 120);
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l3 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t1;
F578::run(($l2 + 152) & 0xFFFFFFFF, $l3);
__storeI64($l2 + 800, 0);
__storeI64($l2 + 792, 4294967295);
__storeI64($l2 + 720, 0);
__storeI64($l2 + 712, 0);
__storeI64($l2 + 704, 0);
__storeI64($l2 + 760, 0);
__storeI64($l2 + 768, 0);
__storeI64($l2 + 776, 0);
__storeI328($l2 + 812, 0);
__storeI64($l2 + 784, 0);
__storeI32($l2 + 736, 309776);
__storeI32($l2 + 728, 4294967295);
__storeI64($l2 + 740, 0);
__storeI64($l2 + 748, 0);
__storeI32($l2 + 756, 0);
__storeI3216($l2 + 813, 256);
__storeI32($l2 + 808, 4294967295);
F579::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 152) & 0xFFFFFFFF, $l1, 1);
$l1 = ($l2 + 480) & 0xFFFFFFFF;
do {
$t2 = __loadI64($l2 + 496);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI6432U($l2 + 480);
F70::run($t4);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l1 = ($l2 + 504) & 0xFFFFFFFF;
do {
$t5 = __loadI64($l2 + 520);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = __loadI6432U($l2 + 504);
F70::run($t7);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l1 = ($l2 + 576) & 0xFFFFFFFF;
do {
$t8 = __loadI64($l2 + 592);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = __loadI6432U($l2 + 576);
F70::run($t10);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l1 = ($l2 + 600) & 0xFFFFFFFF;
do {
$t11 = __loadI64($l2 + 616);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = __loadI6432U($l2 + 600);
F70::run($t13);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l4 = ($l2 + 624) & 0xFFFFFFFF;
do {
$t14 = __loadI64($l2 + 640);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI6432U($l2 + 624);
F70::run($t16);
} while (false);
$l1 = ($l2 + 736) & 0xFFFFFFFF;
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
do {
$t17 = __loadI64($l2 + 752);
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F61::run($l1);
} while (false);
$l4 = ($l2 + 760) & 0xFFFFFFFF;
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
do {
$t19 = __loadI64($l2 + 776);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$t21 = __loadI6432U($l2 + 760);
F70::run($t21);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l5 = ($l2 + 456) & 0xFFFFFFFF;
do {
do {
do {
$t22 = __loadI64($l2 + 464);
$l6 = $t22;
$t23 = !__ltu64(((__ltu64(1024, $l3)) ? (__divu64($l3, 12)) : 64), $l6);
if ($t23) { break 1; }
$t24 = __ltu64(4096, $l6);
if ($t24) { break 2; }
} while (false);
$t25 = __loadI64($l2 + 472);
$l7 = $t25;
$t26 = __loadI32($l2 + 460);
$l1 = $t26;
$t27 = __loadI32($l2 + 456);
$l8 = $t27;
break 2;
} while (false);
$l1 = 0;
$l3 = 0;
F138::run(($l2 + 40) & 0xFFFFFFFF, 0, 0, 0, 28, $l6, 0, 4067153801);
$t28 = __loadI64($l2 + 464);
$l6 = $t28;
$t29 = __loadI32($l2 + 40);
$l8 = $t29;
$t30 = __loadI64($l2 + 56);
$l7 = $t30;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l6 === $l3);
if ($t31) { break 2; }
$t32 = __loadI32($l2 + 456);
$l4 = ($t32 + $l1) & 0xFFFFFFFF;
$t33 = __loadI64($l4);
__storeI64($l2 + 64, $t33);
$t34 = __loadI64($l4 + 8);
__storeI64($l2 + 72, $t34);
$t35 = __loadI64($l4 + 16);
__storeI64($l2 + 80, $t35);
$t36 = __loadI32($l4 + 24);
__storeI32($l2 + 88, $t36);
do {
$t37 = __ltu64($l3, $l7);
if ($t37) { break 1; }
F68::run(($l2 + 24) & 0xFFFFFFFF, $l8, $l3, $l7, 28, 4067153801);
$t38 = __loadI32($l2 + 24);
$l8 = $t38;
$t39 = __loadI64($l2 + 32);
$l7 = $t39;
} while (false);
$l4 = ($l8 + $l1) & 0xFFFFFFFF;
$t40 = __loadI32($l2 + 88);
__storeI32($l4 + 24, $t40);
$t41 = __loadI64($l2 + 80);
__storeI64($l4 + 16, $t41);
$t42 = __loadI64($l2 + 72);
__storeI64($l4 + 8, $t42);
$t43 = __loadI64($l2 + 64);
__storeI64($l4, $t43);
$l3 = __add64($l3, 1);
$l1 = ($l1 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l1 = 0;
$t44 = __loadI64($l2 + 472);
$t45 = ($t44 === 0);
if ($t45) { break 1; }
$t46 = __loadI6432U($l2 + 456);
F70::run($t46);
} while (false);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
$t47 = __loadI64($l2 + 528);
__storeI64($l0 + 168, $t47);
$t48 = __loadI64($l2 + 536);
__storeI64($l0 + 176, $t48);
$t49 = __loadI64($l2 + 544);
__storeI64($l0 + 184, $t49);
__storeI64($l2 + 528, 0);
__storeI64($l2 + 536, 0);
__storeI64($l2 + 544, 0);
$t50 = __loadI64($l2 + 448);
__storeI64($l2 + 120, $t50);
$t51 = __loadI64($l2 + 440);
__storeI64($l2 + 112, $t51);
$t52 = __loadI64($l2 + 432);
__storeI64($l2 + 104, $t52);
$t53 = __loadI64($l2 + 424);
__storeI64($l2 + 96, $t53);
__storeI64($l2 + 448, 0);
__storeI64($l2 + 440, 0);
__storeI64($l2 + 432, 0);
__storeI64($l2 + 424, 0);
F567::run($l2, ($l2 + 96) & 0xFFFFFFFF);
$t54 = __loadI32($l2);
$l4 = $t54;
$t55 = __loadI64($l2 + 8);
$l3 = $t55;
$t56 = __loadI64($l2 + 16);
__storeI64($l0 + 208, $t56);
__storeI64($l0 + 200, $l3);
__storeI32($l0 + 196, 0);
__storeI32($l0 + 192, $l4);
$t57 = __loadI64($l2 + 568);
__storeI64($l0 + 232, $t57);
$t58 = __loadI64($l2 + 560);
__storeI64($l0 + 224, $t58);
$t59 = __loadI64($l2 + 552);
__storeI64($l0 + 216, $t59);
__storeI64($l2 + 552, 0);
__storeI64($l2 + 560, 0);
__storeI64($l2 + 568, 0);
$t60 = __loadI64($l2 + 648);
__storeI64($l0 + 240, $t60);
$t61 = __loadI64($l2 + 656);
__storeI64($l0 + 248, $t61);
$t62 = __loadI64($l2 + 664);
__storeI64($l0 + 256, $t62);
__storeI64($l2 + 664, 0);
__storeI64($l2 + 656, 0);
__storeI64($l2 + 648, 0);
__copy($__bloodpdfEngineM, $l0, ($l2 + 152) & 0xFFFFFFFF, 144);
__fill($__bloodpdfEngineM, ($l2 + 152) & 0xFFFFFFFF, 0, 144);
__storeI32($l0 + 264, 0);
__storeI64($l0 + 160, $l7);
__storeI64($l0 + 152, $l6);
__storeI32($l0 + 148, $l1);
__storeI32($l0 + 144, $l8);
F580::run(($l2 + 152) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l2 + 816) & 0xFFFFFFFF;
}
}
