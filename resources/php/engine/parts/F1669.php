<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1669 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l23 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l23;
do {
do {
do {
do {
$t0 = (($l12 & 255) !== 3);
if ($t0) { break 1; }
$l24 = 0;
$t1 = __ltu64((__add64($l20, -9)), -8);
if ($t1) { break 4; }
$t2 = F724::run($l2, $l3, $l19);
$l25 = $t2;
$t3 = !__ltu64($l11, $l10);
if ($t3) { break 2; }
$t4 = __loadI3216U((($l9 + (__mul32((($l11 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF) + 12);
$t5 = F739::run($l2, $l3, __add64($l13, ($l25 & 65535)), $l4, $t4);
$t6 = (($t5 & 255) === 0);
if ($t6) { break 4; }
break 3;
} while (false);
$l24 = 0;
$t7 = __ltu64($l20, 8);
if ($t7) { break 2; }
break 3;
} while (false);
F41::run(538695367, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l26 = ($l0 + 8) & 0xFFFFFFFF;
$l27 = (($l12 & 255) + 4294967295) & 0xFFFFFFFF;
$l28 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l18 === 0);
if ($t8) { break 2; }
F1672::run(($l23 + 32) & 0xFFFFFFFF, $l1, $l2, $l3, $l5, $l6, $l7, $l8, $l9, $l10, $l28);
$l24 = 0;
$t9 = __loadI64($l23 + 32);
$t10 = ($t9 !== 1);
if ($t10) { break 3; }
do {
$t11 = __loadI64($l23 + 40);
$l28 = $t11;
$t12 = !__ltu64($l28, $l10);
if ($t12) { break 1; }
$t13 = __loadI3216U((($l9 + (__mul32((($l28 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF) + 12);
$l25 = $t13;
$t14 = F724::run($l2, $l3, $l17);
$l29 = $t14;
do {
do {
do {
do {
$t15 = $l27;
if ($t15 === 0) { break 1; } elseif ($t15 === 1) { break 3; } else { break 2; }
} while (false);
$t16 = (($l25 & 65535) !== ($l29 & 65535));
if ($t16) { break 7; }
break 3;
} while (false);
$t17 = F739::run($l2, $l3, __add64($l13, ($l29 & 65535)), $l4, $l25);
$t18 = (($t17 & 255) === 0);
if ($t18) { break 6; }
break 2;
} while (false);
$t19 = F1667::run($l2, $l3, $l14, $l4, $l25);
$t20 = (($t19 & 65535) !== ($l29 & 65535));
if ($t20) { break 5; }
} while (false);
$l18 = __add64($l18, -1);
$l17 = __add64($l17, 2);
continue 2;
} while (false);
break;
}
F41::run(538695367, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l23 + 48, $l11);
$l25 = ((($l23 + 48) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l25, 0, 56);
$l18 = 0;
$l30 = $l12 & 255;
$l17 = ((int)(($l30 === 3)));
$l28 = __sub64($l20, $l17);
$l20 = (__ltu64($l20, $l28)) ? 0 : $l28;
$l17 = $l17 << (1 & 63);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l28 = __add64($l18, 1);
do {
$t21 = ($l20 !== $l18);
if ($t21) { break 1; }
$l27 = (($l12 & 255) + 4294967295) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l22 === 0);
if ($t22) { break 2; }
F1671::run($l23, $l1, $l2, $l3, $l5, $l6, $l7, $l8, $l9, $l10, __add64($l11, 1));
$l24 = 0;
$t23 = __loadI64($l23);
$t24 = ($t23 !== 1);
if ($t24) { break 7; }
do {
$t25 = __loadI64($l23 + 8);
$l11 = $t25;
$t26 = !__ltu64($l11, $l10);
if ($t26) { break 1; }
$t27 = __loadI3216U((($l9 + (__mul32((($l11 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF) + 12);
$l25 = $t27;
$t28 = F724::run($l2, $l3, $l21);
$l29 = $t28;
do {
do {
do {
do {
$t29 = $l27;
if ($t29 === 0) { break 1; } elseif ($t29 === 1) { break 3; } else { break 2; }
} while (false);
$t30 = (($l25 & 65535) !== ($l29 & 65535));
if ($t30) { break 11; }
break 3;
} while (false);
$t31 = F739::run($l2, $l3, __add64($l13, ($l29 & 65535)), $l4, $l25);
$t32 = (($t31 & 255) === 0);
if ($t32) { break 10; }
break 2;
} while (false);
$t33 = F1667::run($l2, $l3, $l16, $l4, $l25);
$t34 = (($t33 & 65535) !== ($l29 & 65535));
if ($t34) { break 9; }
} while (false);
$l22 = __add64($l22, -1);
$l21 = __add64($l21, 2);
continue 2;
} while (false);
break;
}
F41::run(538695367, 234);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, $l26, ($l23 + 48) & 0xFFFFFFFF, 64);
__storeI64($l0 + 72, $l28);
$l24 = 1;
break 5;
} while (false);
F1671::run(($l23 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l5, $l6, $l7, $l8, $l9, $l10, __add64($l11, 1));
$l24 = 0;
$t35 = __loadI64($l23 + 16);
$t36 = ($t35 !== 1);
if ($t36) { break 4; }
do {
$t37 = __loadI64($l23 + 24);
$l11 = $t37;
$t38 = !__ltu64($l11, $l10);
if ($t38) { break 1; }
$l14 = __add64($l19, $l17);
$t39 = __ltu64($l14, $l19);
if ($t39) { break 3; }
$t40 = __loadI3216U((($l9 + (__mul32((($l11 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF) + 12);
$l29 = $t40;
$t41 = F724::run($l2, $l3, $l14);
$l27 = $t41;
do {
do {
do {
do {
$t42 = ($l30 + 4294967295) & 0xFFFFFFFF;
if ($t42 === 0) { break 1; } elseif ($t42 === 1) { break 3; } else { break 2; }
} while (false);
$t43 = (($l29 & 65535) !== ($l27 & 65535));
if ($t43) { break 8; }
break 3;
} while (false);
$t44 = F739::run($l2, $l3, __add64($l13, ($l27 & 65535)), $l4, $l29);
$t45 = (($t44 & 255) === 0);
if ($t45) { break 7; }
break 2;
} while (false);
$t46 = F1667::run($l2, $l3, $l15, $l4, $l29);
$t47 = (($t46 & 65535) !== ($l27 & 65535));
if ($t47) { break 6; }
} while (false);
$t48 = ($l18 === 7);
if ($t48) { break 4; }
__storeI64($l25, $l11);
$l25 = ($l25 + 8) & 0xFFFFFFFF;
$l17 = __add64($l17, 2);
$l18 = $l28;
continue 2;
} while (false);
break;
}
F41::run(538695367, 153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(538695367, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(538695367, 200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, $l24);
$__bloodpdfEngineG0 = ($l23 + 112) & 0xFFFFFFFF;
}
}
