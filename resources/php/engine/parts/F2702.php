<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2702 {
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
$l13 = 0;
$l14 = 0;
$l6 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
$t0 = F2612::run($l1, $l2, $l5);
$l8 = $t0;
$t1 = !__ltu64($l8, $l2);
if ($t1) { break 1; }
$t2 = __loadI328U((($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t2;
$t3 = ($l9 < 32);
if ($t3) { break 1; }
$l10 = __add64($l4, 1);
$l11 = __add64($l8, 1);
do {
do {
do {
do {
do {
do {
do {
do {
$t4 = ($l9 !== 34);
if ($t4) { break 1; }
__storeI64($l3, $l11);
break 2;
} while (false);
$t5 = !__ltu64($l11, $l2);
if ($t5) { break 8; }
$t6 = __loadI328U((($l1 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = ($t6 < 32);
if ($t7) { break 8; }
$l12 = ($l1 + 3) & 0xFFFFFFFF;
$l13 = __add64($l8, 2);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = F2612::run($l1, $l2, $l13);
$l11 = $t8;
$t9 = !__ltu64($l11, $l2);
if ($t9) { break 9; }
do {
$l14 = ($l11 & 0xFFFFFFFF);
$t10 = __loadI328U((($l1 + $l14) & 0xFFFFFFFF));
$l9 = $t10;
$t11 = ($l9 === 34);
if ($t11) { break 1; }
$t12 = ($l9 < 32);
if ($t12) { break 10; }
$l13 = __add64($l11, 1);
$t13 = !__ltu64($l13, $l2);
if ($t13) { break 10; }
$t14 = __loadI328U((($l1 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t15 = ($t14 < 32);
if ($t15) { break 10; }
$l11 = __add64($l11, 3);
$l9 = ($l12 + $l14) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __add64($l11, -1);
$t16 = !__ltu64($l13, $l2);
if ($t16) { continue 3; }
$t17 = __loadI328U((($l9 + 4294967295) & 0xFFFFFFFF));
$t18 = ($t17 !== 92);
if ($t18) { continue 3; }
$t19 = !__ltu64($l11, $l2);
if ($t19) { break 11; }
$l11 = __add64($l11, 2);
$t20 = __loadI328U($l9);
$l14 = $t20;
$l9 = ($l9 + 2) & 0xFFFFFFFF;
$t21 = ($l14 >= 32);
if ($t21) { continue 1; }
break 11;
}
} while (false);
break;
}
$l13 = __add64($l11, 1);
$t22 = ($l13 === $l4);
if ($t22) { break 8; }
__storeI64($l3, $l13);
$t23 = ($l8 !== $l11);
if ($t23) { break 2; }
} while (false);
$t24 = __ltu64($l8, $l5);
if ($t24) { break 2; }
do {
$t25 = F2619::run(($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l8, $l5));
$t26 = $t25 & 1;
if ($t26) { break 1; }
__storeI64($l0 + 64, $l4);
__storeI328($l0 + 8, 0);
__storeI328($l0 + 72, 6);
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 3);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 40, 1053233);
__storeI328($l0, 1);
break 9;
} while (false);
do {
do {
$t27 = ($l8 !== $l10);
if ($t27) { break 1; }
$l11 = 0;
$l9 = 1097374;
$l14 = 0;
$l2 = 0;
break 2;
} while (false);
$t28 = __ltu64($l8, $l10);
if ($t28) { break 4; }
F644::run(($l6 + 8) & 0xFFFFFFFF, ($l1 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l8, $l10), 3145218743);
$t29 = __loadI64($l6 + 24);
$l2 = $t29;
$t30 = __loadI64($l6 + 16);
$l11 = $t30;
$t31 = __loadI32($l6 + 12);
$l14 = $t31;
$t32 = __loadI32($l6 + 8);
$l9 = $t32;
} while (false);
__storeI64($l0 + 24, $l2);
__storeI64($l0 + 16, $l11);
__storeI32($l0 + 12, $l14);
__storeI32($l0 + 8, $l9);
__storeI328($l0, 0);
break 8;
} while (false);
$t33 = __ltu64($l11, $l10);
if ($t33) { break 3; }
do {
$t34 = ($l11 !== $l10);
if ($t34) { break 1; }
__storeI64($l0 + 12, 0);
__storeI32($l0 + 8, 1097374);
__storeI328($l0, 0);
__storeI64($l0 + 20, 0);
__storeI32($l0 + 28, 0);
break 8;
} while (false);
$l2 = __sub64($l8, $l10);
$l13 = __sub64($l5, $l10);
$l9 = ($l1 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
$l11 = __sub64($l11, $l10);
$t35 = __ltu64(23, $l11);
if ($t35) { break 1; }
F2703::run(($l6 + 160) & 0xFFFFFFFF, $l9, $l11, $l10, $l13, $l2);
$t36 = __loadI328U($l6 + 160);
$t37 = $t36;
if ($t37) { break 2; }
__storeI64($l6 + 136, 0);
__storeI64($l6 + 144, 0);
__storeI64($l6 + 152, 0);
__storeI64($l6 + 128, 24);
__storeI32($l6 + 120, ($l6 + 136) & 0xFFFFFFFF);
F2704::run(($l6 + 160) & 0xFFFFFFFF, $l9, $l11, ($l6 + 120) & 0xFFFFFFFF, $l10, $l2);
do {
$t38 = __loadI328U($l6 + 160);
$t39 = $t38;
if ($t39) { break 1; }
$t40 = __loadI64($l6 + 168);
$l11 = $t40;
$t41 = !__ltu64($l11, 25);
if ($t41) { break 8; }
F644::run(($l6 + 32) & 0xFFFFFFFF, ($l6 + 136) & 0xFFFFFFFF, $l11, 1013399583);
$t42 = __loadI32($l6 + 32);
$l9 = $t42;
$t43 = __loadI32($l6 + 36);
$l14 = $t43;
$t44 = __loadI64($l6 + 40);
$l11 = $t44;
$t45 = __loadI64($l6 + 48);
__storeI64($l0 + 24, $t45);
__storeI64($l0 + 16, $l11);
__storeI32($l0 + 12, $l14);
__storeI32($l0 + 8, $l9);
__storeI328($l0, 0);
break 11;
} while (false);
__copy($__bloodpdfEngineM, $l7, ($l6 + 168) & 0xFFFFFFFF, 72);
break 3;
} while (false);
F2703::run(($l6 + 160) & 0xFFFFFFFF, $l9, $l11, $l10, $l13, $l2);
do {
do {
do {
$t46 = __loadI328U($l6 + 160);
$t47 = $t46;
if ($t47) { break 1; }
F78::run(($l6 + 56) & 0xFFFFFFFF, 0, 0, 0, 0, $l11, 1, 3280318015);
__storeI64($l6 + 248, $l11);
$t48 = __loadI64($l6 + 56);
$l8 = $t48;
$l14 = ($l8 & 0xFFFFFFFF);
__storeI32($l6 + 240, $l14);
$t49 = __loadI64($l6 + 72);
$l13 = $t49;
F2704::run(($l6 + 160) & 0xFFFFFFFF, $l9, $l11, ($l6 + 240) & 0xFFFFFFFF, $l10, $l2);
$t50 = __loadI328U($l6 + 160);
$t51 = ($t50 === 0);
if ($t51) { break 3; }
$t52 = __loadI64($l6 + 192);
$l11 = $t52;
$t53 = __loadI64($l6 + 184);
$l2 = $t53;
$t54 = __loadI64($l6 + 176);
$l13 = $t54;
$t55 = __loadI32($l6 + 172);
$l9 = $t55;
$t56 = __loadI32($l6 + 168);
$l14 = $t56;
__copy($__bloodpdfEngineM, ($l6 + 80) & 0xFFFFFFFF, ((($l6 + 160) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 40);
F85::run($l8 & 4294967295);
break 2;
} while (false);
$t57 = __loadI64($l6 + 192);
$l11 = $t57;
$t58 = __loadI64($l6 + 184);
$l2 = $t58;
$t59 = __loadI64($l6 + 176);
$l13 = $t59;
$t60 = __loadI32($l6 + 172);
$l9 = $t60;
$t61 = __loadI32($l6 + 168);
$l14 = $t61;
__copy($__bloodpdfEngineM, ($l6 + 80) & 0xFFFFFFFF, ((($l6 + 160) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 40);
} while (false);
__storeI64($l0 + 32, $l11);
__storeI64($l0 + 24, $l2);
__storeI64($l0 + 16, $l13);
__storeI32($l0 + 12, $l9);
__storeI32($l0 + 8, $l14);
__copy($__bloodpdfEngineM, ($l0 + 40) & 0xFFFFFFFF, ($l6 + 80) & 0xFFFFFFFF, 40);
break 3;
} while (false);
$t62 = __loadI64($l6 + 168);
$l2 = $t62;
$t63 = __ltu64($l11, $l2);
if ($t63) { break 7; }
do {
$t64 = ($l2 !== 0);
if ($t64) { break 1; }
F85::run($l8 & 4294967295);
$l14 = 0;
$l13 = 0;
} while (false);
__storeI64($l0 + 24, $l13);
__storeI64($l0 + 16, $l2);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l14);
__storeI328($l0, 0);
break 9;
} while (false);
__copy($__bloodpdfEngineM, $l7, ($l6 + 168) & 0xFFFFFFFF, 72);
} while (false);
$t65 = __loadI328U($l0 + 72);
$l9 = $t65;
F183::run($l7);
__storeI64($l0 + 64, $l4);
__storeI328($l0 + 8, 0);
__storeI328($l0 + 72, $l9);
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 3);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 40, 1053233);
__storeI328($l0, 1);
break 7;
} while (false);
F48::run(1572609371, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1572609371, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1572609371, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(506699791, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(506699791, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l3, $l4);
$l9 = ((($l6 + 160) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
F1079::run($l9, $l1, $l2, $l4);
__copy($__bloodpdfEngineM, $l7, $l9, 72);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 256) & 0xFFFFFFFF;
}
}
