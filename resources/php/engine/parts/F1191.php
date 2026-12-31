<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1191 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l5 = ($__bloodpdfEngineG0 - 528) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = __loadI6416U($l1 + 100);
$l6 = $t0;
$t1 = ($l6 === 0);
if ($t1) { break 1; }
$l7 = ($l0 + 3296) & 0xFFFFFFFF;
$l8 = ($l0 + 3424) & 0xFFFFFFFF;
$l9 = ($l0 + 4896) & 0xFFFFFFFF;
$l10 = ($l0 + 3032) & 0xFFFFFFFF;
$l11 = ($l0 + 4056) & 0xFFFFFFFF;
$l12 = ((($l5 + 476) & 0xFFFFFFFF) + 14) & 0xFFFFFFFF;
$t2 = __loadI6432U($l1 + 96);
$l13 = $t2;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l14 === $l6);
if ($t3) { break 2; }
$l15 = __add64($l14, $l13);
$t4 = __loadI64($l0 + 4272);
$t5 = !__ltu64($l15, $t4);
if ($t5) { break 2; }
F844::run(($l5 + 296) & 0xFFFFFFFF, $l11, $l15);
$t6 = __loadI3216U($l5 + 326);
F845::run(($l5 + 276) & 0xFFFFFFFF, $l11, $t6);
$t7 = __loadI3216U($l5 + 284);
$l1 = $t7;
do {
do {
$t8 = __loadI3216U($l5 + 288);
$t9 = (($t8 & 1) === 0);
if ($t9) { break 1; }
$t10 = ($l1 <= 13);
if ($t10) { break 1; }
$t11 = __loadI64($l4 + 32);
$t12 = !__ltu64(((__add64($l1, 4294967282)) & 4294967295), $t11);
if ($t12) { break 1; }
$t13 = __loadF64($l5 + 296);
$l16 = (\floor((($t13 * (1.3333333333333333)) + (0.5)))) * (0.75);
break 2;
} while (false);
$t14 = __loadF64($l5 + 296);
$l16 = $t14;
} while (false);
$l14 = __add64($l14, 1);
do {
do {
do {
$t15 = F1189::run($l4, $l1);
$t16 = $t15 & 1;
if ($t16) { break 1; }
F844::run(($l5 + 496) & 0xFFFFFFFF, $l11, $l15);
$t17 = __loadI3216U($l5 + 526);
F845::run(($l5 + 476) & 0xFFFFFFFF, $l11, $t17);
$t18 = __loadI328U($l5 + 493);
$l1 = $t18;
$t19 = ($l1 === 0);
if ($t19) { break 1; }
$t20 = ($l1 !== 255);
if ($t20) { break 1; }
$t21 = __loadI3216U($l5 + 524);
$l17 = $t21;
$t22 = (($l17 & 65535) === 0);
if ($t22) { break 1; }
$t23 = __loadI3216U($l5 + 484);
$l1 = $t23;
$t24 = ($l1 < 14);
if ($t24) { break 1; }
$t25 = __loadI32($l0 + 3456);
$t26 = ($t25 <= $l1);
if ($t26) { break 1; }
$t27 = __loadI3216U($l5 + 488);
$l18 = $t27;
$t28 = $l18 & 18;
if ($t28) { break 1; }
$t29 = (($l18 & 12) === 4);
if ($t29) { break 1; }
$t30 = __loadF32($l5 + 480);
$t31 = ($t30 != (0.0));
if ($t31) { break 1; }
$t32 = __loadI3216U($l5 + 486);
$t33 = $t32 & 65535;
if ($t33) { break 1; }
$l19 = $l17;
F1022::run($l10, $l3);
F104::run($l7, $l8, $l12);
$t34 = __loadF32($l5 + 476);
F105::run($l7, $l8, $l1, $t34);
do {
$t35 = __loadI328U($l0 + 3180);
$t36 = ($t35 !== 1);
if ($t36) { break 1; }
$t37 = __loadI32($l5 + 520);
F106::run($l10, $l8, $t37);
} while (false);
$l17 = $l18 & 8;
$l20 = $l19 & 65535;
$t38 = __loadF32($l5 + 504);
$l21 = $t38;
$l22 = $l3 - $l16;
F110::run($l7, $l8, $l21, $l22);
$t39 = __loadI6432U($l5 + 512);
$l23 = $t39;
$t40 = __loadI32($l5 + 516);
$l1 = $t40;
$t41 = ($l1 === 4294967295);
if ($t41) { break 2; }
$l24 = __add64($l20, -1);
$l19 = $l24;
$l25 = $l1;
$l26 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l19 === 0);
if ($t42) { break 3; }
$l19 = __add64($l19, -1);
$t43 = F1192::run($l11, $l26);
$l27 = $t43;
$l26 = __add64($l26, 1);
$t44 = (((int)((((\abs($l27))) > (0.001)))) === 0);
if ($t44) { continue 1; }
break;
}
$l28 = 0;
__storeI64($l5 + 464, 0);
__storeI64($l5 + 456, 2);
__storeI32($l5 + 452, 0);
__storeI32($l5 + 448, 278763);
F89::run($l8, ($l5 + 448) & 0xFFFFFFFF);
$l29 = __add64($l23, 1);
$l26 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l19 = $l26;
$t45 = ($l24 === $l19);
if ($t45) { break 2; }
$l26 = __add64($l19, 1);
$t46 = F1192::run($l11, __add64($l25, $l19));
$l16 = $t46;
$t47 = (((int)(((\abs($l16)) > (0.001)))) === 0);
if ($t47) { continue 1; }
F1187::run($l8, $l11, __add64($l28, $l23), __add64($l29, $l19));
__storeI64($l5 + 440, 0);
__storeI64($l5 + 432, 2);
__storeI32($l5 + 428, 0);
__storeI32($l5 + 424, 306248);
F89::run($l8, ($l5 + 424) & 0xFFFFFFFF);
F94::run($l8, -$l16);
__storeI64($l5 + 416, 0);
__storeI64($l5 + 408, 2);
__storeI32($l5 + 404, 0);
__storeI32($l5 + 400, 278858);
F89::run($l8, ($l5 + 400) & 0xFFFFFFFF);
$l28 = $l26;
continue 1;
}
} while (false);
F1187::run($l8, $l11, __add64($l28, $l23), __add64($l23, $l20));
__storeI32($l5 + 376, 307331);
$l19 = 6;
$l1 = ($l5 + 376) & 0xFFFFFFFF;
break 3;
} while (false);
F1193::run(($l5 + 32) & 0xFFFFFFFF, $l11, $l15);
__storeF64($l5 + 184, $l16);
F1194::run($l4, ($l5 + 32) & 0xFFFFFFFF);
$t48 = __loadI32($l0 + 4896);
$l1 = $t48;
do {
$t49 = __loadI64($l0 + 4904);
$l15 = $t49;
$t50 = __loadI64($l0 + 4912);
$l19 = $t50;
$t51 = __ltu64($l15, $l19);
if ($t51) { break 1; }
F68::run($l5, $l1, $l15, $l19, 584, 3100105715);
$t52 = __loadI32($l5);
$l1 = $t52;
$t53 = __loadI64($l5 + 8);
$l19 = $t53;
__storeI64($l0 + 4896, 0);
__storeI64($l0 + 4912, $l19);
__storeI32($l0 + 4896, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l15 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l1 + 8) & 0xFFFFFFFF, ($l5 + 32) & 0xFFFFFFFF, 240);
__storeI328($l1, 23);
__storeI64($l0 + 4904, __add64($l15, 1));
$t54 = __loadI328U($l0 + 5210);
F1021::run($l10, $l2, $l3, $l9, $t54);
continue 3;
} while (false);
F88::run($l8, 60);
F1187::run($l8, $l11, $l23, __add64($l23, $l20));
__storeI32($l5 + 352, 306862);
$l19 = 5;
$l1 = ($l5 + 352) & 0xFFFFFFFF;
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, $l19);
__storeI32($l1 + 4, 0);
F89::run($l8, $l1);
do {
$t55 = ($l17 === 0);
if ($t55) { break 1; }
F1188::run(($l5 + 16) & 0xFFFFFFFF, $l11, ($l15 & 0xFFFFFFFF));
$t56 = __loadI64($l5 + 16);
$l15 = $t56;
$t57 = (($l15 & 255) !== 1);
if ($t57) { break 1; }
$l15 = __shru64($l15, 32);
$t58 = __loadI64($l5 + 24);
$l19 = $t58;
$t59 = __loadI64($l0 + 4184);
$l26 = $t59;
$t60 = __ltu64($l26, (__add64($l15, $l19)));
if ($t60) { break 1; }
$t61 = __loadI32($l0 + 4176);
F84::run($l7, $l8, (((($l26 === 0)) ? 437376 : $t61) + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l19, $l21, $l22);
} while (false);
$t62 = __loadI328U($l0 + 3180);
$t63 = ($t62 !== 1);
if ($t63) { continue 1; }
__storeI64($l5 + 344, 0);
__storeI64($l5 + 336, 4);
__storeI32($l5 + 332, 0);
__storeI32($l5 + 328, 307373);
F89::run($l8, ($l5 + 328) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 528) & 0xFFFFFFFF;
}
}
