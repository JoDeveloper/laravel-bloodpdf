<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2537 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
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
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI32($l0 + 760);
$t1 = ($t0 !== 4294967295);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 768);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI328U($l0 + 798);
$t5 = $t4 & 1;
if ($t5) { break 1; }
$t6 = __loadI328U($l0 + 799);
$t7 = $t6 & 1;
if ($t7) { break 1; }
$t8 = __loadI64($l0 + 448);
$l1 = $t8;
$t9 = __ltu64($l1, 3);
if ($t9) { break 1; }
$t10 = __loadI32($l0 + 544);
$t11 = $t10;
if ($t11) { break 1; }
$t12 = __loadI64($l0 + 472);
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
$t14 = __loadI64($l0 + 280);
$l2 = $t14;
$t15 = __loadI32($l0 + 440);
$l3 = $t15;
$l4 = ($l1 & 0xFFFFFFFF);
$l5 = ($l3 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t16 = __loadI32((($l5 + 4294967292) & 0xFFFFFFFF));
$l6 = $t16;
$t17 = !__ltu64($l6, $l2);
if ($t17) { break 2; }
$t18 = __loadI64($l0 + 400);
$l7 = $t18;
$t19 = __loadI32($l0 + 272);
$l8 = $t19;
$t20 = __loadI3216U((((($l8 + (__mul32($l6, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l9 = $t20;
$t21 = !__ltu64($l9, $l7);
if ($t21) { break 3; }
$t22 = __loadI32((($l5 + 4294967288) & 0xFFFFFFFF));
$l5 = $t22;
$t23 = !__ltu64($l5, $l2);
if ($t23) { break 4; }
$t24 = __loadI3216U((((($l8 + (__mul32($l5, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l10 = $t24;
$t25 = !__ltu64($l10, $l7);
if ($t25) { break 5; }
$t26 = __loadI32($l0 + 392);
$l11 = $t26;
$l5 = ($l11 + (__mul32($l9, 24))) & 0xFFFFFFFF;
$t27 = __loadI64($l5 + 16);
$l12 = $t27;
$t28 = __loadI64($l5 + 8);
$l13 = (int)(($l12 < -6917529027641081856));
$t29 = ((($l13) ? ((__shru64($l12, 56)) & 31) : $t28) !== 5);
if ($t29) { break 1; }
$l9 = ($l11 + (__mul32($l10, 24))) & 0xFFFFFFFF;
$t30 = __loadI64($l9 + 16);
$l12 = $t30;
$t31 = __loadI32($l9);
$l10 = $t31;
$t32 = __loadI64($l9 + 8);
$l14 = $t32;
$t33 = __loadI32($l5);
$t34 = F21::run(($l13) ? $l5 : $t33, 1050011, 5);
$t35 = $t34;
if ($t35) { break 1; }
$l5 = (int)(($l12 < -6917529027641081856));
$t36 = ((($l5) ? ((__shru64($l12, 56)) & 31) : $l14) !== 5);
if ($t36) { break 1; }
$t37 = F21::run(($l5) ? $l9 : $l10, 1058726, 5);
$t38 = $t37;
if ($t38) { break 1; }
$l1 = __add64($l1, -3);
$l9 = ((((($l4 << (2 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = __loadI32($l9);
$l5 = $t39;
$t40 = !__ltu64($l5, $l2);
if ($t40) { break 7; }
$t41 = __loadI3216U((((($l8 + (__mul32($l5, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l5 = $t41;
$t42 = !__ltu64($l5, $l7);
if ($t42) { break 8; }
$l5 = ($l11 + (__mul32($l5, 24))) & 0xFFFFFFFF;
$t43 = __loadI32($l5);
$t44 = __loadI64($l5 + 16);
$l12 = $t44;
$l13 = (int)(($l12 < -6917529027641081856));
$l10 = ($l13) ? $l5 : $t43;
do {
do {
do {
$t45 = __loadI64($l5 + 8);
$l12 = ($l13) ? ((__shru64($l12, 56)) & 31) : $t45;
$t46 = ($l12 !== 4);
if ($t46) { break 1; }
$t47 = __loadI32($l10);
$t48 = ($t47 === 2036625250);
if ($t48) { break 3; }
$t49 = __loadI32($l10);
$l5 = $t49;
$l5 = ((int)(($l5 === 1836216166))) | ((int)(($l5 === 1852399981)));
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t50 = ((($l12 & 0xFFFFFFFF)) + 4294967293) & 0xFFFFFFFF;
if ($t50 === 0) { break 1; } elseif ($t50 === 1) { break 11; } elseif ($t50 === 2) { break 3; } elseif ($t50 === 3) { break 4; } elseif ($t50 === 4) { break 2; } elseif ($t50 === 5) { break 5; } elseif ($t50 === 6) { break 11; } elseif ($t50 === 7) { break 6; } else { break 11; }
} while (false);
$t51 = __loadI6416U($l10);
$t52 = __loadI648U((($l10 + 2) & 0xFFFFFFFF));
$l12 = $t51 | ($t52 << (16 & 63));
$l5 = ((int)(($l12 === 7758190))) | ((int)(($l12 === 7760228)));
break 7;
} while (false);
$l5 = 1;
$t53 = __loadI6432U((($l10 + 3) & 0xFFFFFFFF));
$t54 = __loadI6432U($l10);
$l12 = ($t53 << (32 & 63)) | $t54;
$t55 = ($l12 === 7308325599707427425);
if ($t55) { break 6; }
$t56 = ($l12 === 7957695015476749683);
if ($t56) { break 6; }
$t57 = ($l12 === 8317138478814225764);
if ($t57) { break 6; }
break 9;
} while (false);
$l5 = 1;
$t58 = __loadI6432U((($l10 + 1) & 0xFFFFFFFF));
$t59 = __loadI6432U($l10);
$t60 = ((($t58 << (32 & 63)) | $t59) === 7306080439828575073);
if ($t60) { break 5; }
break 8;
} while (false);
$l5 = 1;
$t61 = __loadI6432U((($l10 + 2) & 0xFFFFFFFF));
$t62 = __loadI6432U($l10);
$l12 = ($t61 << (32 & 63)) | $t62;
$t63 = ($l12 === 7310034232387529062);
if ($t63) { break 4; }
$t64 = ($l12 === 7453295074007411044);
if ($t64) { break 4; }
$t65 = ($l12 === 8243105062430270824);
if ($t65) { break 4; }
$t66 = ($l12 === 8243122710720177507);
if ($t66) { break 4; }
$t67 = ($l12 === 8243122715015212902);
if ($t67) { break 4; }
break 7;
} while (false);
$t68 = __loadI64($l10);
$t69 = ($t68 === 8387236756199926118);
if ($t69) { break 2; }
break 6;
} while (false);
$t70 = F21::run($l10, 1057623, 10);
$t71 = $t70;
if ($t71) { break 5; }
} while (false);
$l5 = 1;
} while (false);
$t72 = ($l1 === 0);
if ($t72) { break 3; }
$l9 = ($l9 + 4294967292) & 0xFFFFFFFF;
$l1 = __add64($l1, -1);
$t73 = $l5;
if ($t73) { continue 2; }
break 3;
} while (false);
break;
}
__storeI32($l0 + 760, $l6);
__storeI64($l0 + 764, 0);
__storeI32($l0 + 616, $l6);
__storeI64($l0 + 592, $l2);
$t74 = __loadI64($l0 + 376);
__storeI64($l0 + 608, $t74);
$t75 = __loadI64($l0 + 352);
__storeI64($l0 + 600, $t75);
do {
$t76 = __loadI64($l0 + 736);
$t77 = ($t76 === 0);
if ($t77) { break 1; }
__storeI64($l0 + 736, 0);
} while (false);
__storeI328($l0 + 797, 0);
__storeI64($l0 + 772, 0);
} while (false);
return;
} while (false);
F48::run(1908653725, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1908653725, 37);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1908653725, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1908653725, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1908653725, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1908653725, 84);
throw new \RuntimeException('wasm trap: unreachable');
}
}
