<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2338 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
$l18 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l18 === $l1);
if ($t0) { break 2; }
$t1 = __loadI64($l4 + 392);
$t2 = __loadI32((($l0 + (((($l18 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $t2;
$t3 = !__ltu64($l19, $t1);
if ($t3) { break 3; }
$l18 = __add64($l18, 1);
do {
$t4 = __loadI32($l4 + 384);
$l20 = ($t4 + (__mul32($l19, 144))) & 0xFFFFFFFF;
$t5 = __loadI64((($l20 + 112) & 0xFFFFFFFF));
$l21 = $t5;
$t6 = ($l21 === 0);
if ($t6) { break 1; }
$t7 = __loadI32($l20 + 104);
$l22 = $t7;
$t8 = ($l7 === 0);
if ($t8) { continue 2; }
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l23 === $l21);
if ($t9) { break 2; }
$l24 = ($l22 + (__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l25 = ($l24 + 24) & 0xFFFFFFFF;
F831::run($l17, $l25);
$t10 = __loadI64($l17 + 16);
$l26 = $t10;
__storeI64($l17 + 40, $l26);
$t11 = __loadI64($l17 + 8);
__storeI64($l17 + 32, $t11);
$t12 = __loadI64($l17);
__storeI64($l17 + 24, $t12);
do {
do {
do {
$t13 = F344::run(($l17 + 24) & 0xFFFFFFFF, 1240288);
$t14 = (($t13 & 1) === 0);
if ($t14) { break 1; }
$l27 = 1;
$t15 = ($l26 >= 1);
if ($t15) { break 2; }
break 3;
} while (false);
do {
$t16 = F344::run(($l17 + 24) & 0xFFFFFFFF, 1234864);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
$l27 = 1;
$t18 = ($l26 >= 1);
if ($t18) { break 2; }
break 3;
} while (false);
$t19 = F344::run(($l17 + 24) & 0xFFFFFFFF, 1234936);
$l27 = $t19;
$t20 = ($l26 < 1);
if ($t20) { break 2; }
} while (false);
F64::run(($l17 + 24) & 0xFFFFFFFF);
} while (false);
$l23 = __add64($l23, 1);
$l28 = ($l24 + 16) & 0xFFFFFFFF;
$l29 = ($l24 + 8) & 0xFFFFFFFF;
$l30 = $l27 & 1;
$l26 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l31 = __add64($l26, -1);
$t21 = ($l26 < 1);
if ($t21) { continue 4; }
$l32 = ($l6 + (__mul32((($l31 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
do {
do {
do {
$t22 = __loadI64($l28);
$l26 = $t22;
$t23 = __loadI64($l29);
$l27 = (int)(($l26 < -6917529027641081856));
$l33 = ($l27) ? ((__shru64($l26, 56)) & 31) : $t23;
$t24 = ($l33 === 0);
if ($t24) { break 1; }
$t25 = __loadI64((($l32 + 16) & 0xFFFFFFFF));
$l26 = $t25;
$t26 = __loadI64((($l32 + 8) & 0xFFFFFFFF));
$t27 = (((($l26 < -6917529027641081856)) ? ((__shru64($l26, 56)) & 31) : $t26) === 0);
if ($t27) { break 3; }
F880::run(($l17 + 24) & 0xFFFFFFFF, $l32);
$t28 = __loadI32($l24);
$l34 = ($l27) ? $l24 : $t28;
$l35 = ($l33 & 0xFFFFFFFF);
$t29 = __loadI64($l17 + 40);
$l36 = $t29;
$t30 = __loadI64($l17 + 32);
$l37 = $t30;
$l26 = $l37;
$t31 = __loadI32($l17 + 24);
$l38 = $t31;
$l27 = $l38;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = ($l26 === 0);
if ($t32) { break 3; }
do {
do {
$t33 = __loadI64((($l27 + 16) & 0xFFFFFFFF));
$l39 = $t33;
$t34 = __loadI64((($l27 + 8) & 0xFFFFFFFF));
$l40 = (int)(($l39 < -6917529027641081856));
$t35 = ((($l40) ? ((__shru64($l39, 56)) & 31) : $t34) !== $l33);
if ($t35) { break 1; }
$t36 = __loadI32($l27);
$t37 = F21::run(($l40) ? $l27 : $t36, $l34, $l35);
$t38 = ($t37 === 0);
if ($t38) { break 2; }
} while (false);
$l26 = __add64($l26, -1);
$l27 = ($l27 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F347::run($l38, $l37, $l36);
} while (false);
do {
do {
$t39 = $l30;
if ($t39) { break 1; }
$t40 = __loadI328U($l32 + 52);
$l27 = $t40;
break 2;
} while (false);
$l27 = 1;
$l26 = $l31;
$t41 = __loadI328U($l32 + 52);
$t42 = ($t41 !== 1);
if ($t42) { continue 4; }
} while (false);
$t43 = __loadF64($l32 + 24);
$t44 = __loadF64($l32 + 32);
$t45 = __loadF64($l32 + 40);
$l41 = $t45;
$t46 = F1744::run($l25, $t43, $t44, (($l41 > (0.0))) ? $l41 : (12.0), 1, $l27, 0);
$t47 = (($t46 & 1) === 0);
if ($t47) { continue 6; }
continue 4;
} while (false);
F347::run($l38, $l37, $l36);
} while (false);
$l26 = $l31;
continue 1;
}
break;
}
} while (false);
do {
$t48 = __loadI328U($l20 + 139);
$t49 = $t48;
if ($t49) { break 1; }
__storeI32($l17 + 24, 32768);
$t50 = F1564::run($l2, $l3, $l5, $l20, 0, ($l17 + 24) & 0xFFFFFFFF);
$t51 = (($t50 & 1) === 0);
if ($t51) { continue 2; }
} while (false);
do {
$t52 = __loadI328U($l20 + 137);
$t53 = ($t52 !== 1);
if ($t53) { break 1; }
__storeI328($l16, 1);
} while (false);
$l27 = $l8;
do {
do {
do {
do {
do {
do {
do {
do {
$t54 = __loadI328U($l20 + 76);
$t55 = $t54;
if ($t55 === 0) { break 8; } elseif ($t55 === 1) { break 1; } elseif ($t55 === 2) { break 2; } elseif ($t55 === 3) { break 3; } elseif ($t55 === 4) { break 4; } elseif ($t55 === 5) { break 5; } elseif ($t55 === 6) { break 6; } elseif ($t55 === 7) { break 7; } else { break 8; }
} while (false);
$l27 = $l9;
break 7;
} while (false);
$l27 = $l10;
break 6;
} while (false);
$l27 = $l11;
break 5;
} while (false);
$l27 = $l12;
break 4;
} while (false);
$l27 = $l13;
break 3;
} while (false);
$l27 = $l14;
break 2;
} while (false);
$l27 = $l15;
} while (false);
$t56 = F74::run($l27, 4, 2331014567);
__storeI32($t56, $l19);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l17 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1165507283, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
