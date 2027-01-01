<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F738 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l21 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l21;
$l22 = 1;
$l23 = $l5;
do {
do {
do {
do {
do {
do {
do {
$t0 = (($l11 & 1) === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 5456);
$t2 = !__ltu64($l23, $t1);
if ($t2) { break 2; }
$t3 = __loadI32($l0 + 5448);
$t4 = __loadI64((((($t3 + (__mul32($l5, 920))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l22 = (int)(!__ltu64($l8, $t4));
} while (false);
do {
$t5 = ($l7 > (0.0));
if ($t5) { break 1; }
$t6 = $l22;
if ($t6) { break 7; }
} while (false);
$t7 = __loadI64($l0 + 5456);
$t8 = !__ltu64($l23, $t7);
if ($t8) { break 2; }
$t9 = __loadI32($l0 + 5448);
$l22 = ($t9 + (__mul32($l5, 920))) & 0xFFFFFFFF;
$t10 = __loadF64($l22 + 808);
$l24 = $l4 + $t10;
$t11 = __loadF64($l22 + 816);
$l25 = $t11;
$l4 = 0.0;
do {
$t12 = (($l16 & 1) === 0);
if ($t12) { break 1; }
$l4 = 0.0;
$t13 = (((int)(($l15 > (0.5)))) === 0);
if ($t13) { break 1; }
$l4 = 0.0;
$t14 = __loadF64($l22 + 824);
$l15 = $t14 - $l15;
$t15 = (((int)(((\abs($l15)) > (0.5)))) === 0);
if ($t15) { break 1; }
$l4 = $l15;
} while (false);
$t16 = __loadF64($l1 + 16);
$l15 = $t16;
$t17 = F152::run(0.0, $l4 + $l15);
$l4 = $t17;
$t18 = F152::run(0.0, $l3 + ($l4 - $l15));
$l15 = $t18;
__storeF64($l21 + 184, $l4);
$t19 = __loadF64($l1);
__storeF64($l21 + 168, $l24 + $t19);
__storeF64($l21 + 192, $l7);
$l4 = $l6 + $l25;
__storeF64($l21 + 176, $l4);
$l9 = ($l13 & 1) ? $l9 : (0.0);
$t20 = F152::run(0.0, ($l7 - $l9) - (($l14 & 1) ? $l10 : (0.0)));
__storeF64($l21 + 160, $t20);
__storeF64($l21 + 152, $l15);
__storeF64($l21 + 144, $l9 + $l4);
__storeF64($l21 + 136, $l24 + $l2);
do {
do {
$t21 = (($l11 & 1) === 0);
if ($t21) { break 1; }
F614::run(($l21 + 112) & 0xFFFFFFFF, $l0, $l5, $l8);
break 2;
} while (false);
__storeI64($l21 + 128, 0);
__storeI64($l21 + 120, 0);
__storeI64($l21 + 112, 0);
} while (false);
$l22 = ($l0 + 5424) & 0xFFFFFFFF;
F599::run(($l21 + 8) & 0xFFFFFFFF, $l1, ($l21 + 168) & 0xFFFFFFFF, ($l21 + 136) & 0xFFFFFFFF, $l13, $l14, ($l21 + 112) & 0xFFFFFFFF, ($l0 + 4112) & 0xFFFFFFFF, ($l0 + 4952) & 0xFFFFFFFF, $l22);
do {
$t22 = (($l17 & 1) === 0);
if ($t22) { break 1; }
$t23 = $l12 & 1;
if ($t23) { break 1; }
$l1 = (($l14 & 1) ? 0 : 2) | (($l13 ^ 4294967295) & 1);
$t24 = ($l1 === 0);
if ($t24) { break 1; }
$t25 = F147::run(($l21 + 8) & 0xFFFFFFFF, $l22);
$l26 = $t25;
$t26 = __loadI64($l0 + 5432);
$l27 = $t26;
$t27 = __loadI32($l0 + 5424);
$l22 = $t27;
do {
$t28 = (($l18 & 1) === 0);
if ($t28) { break 1; }
$t29 = !__ltu64($l26, $l27);
if ($t29) { break 5; }
do {
$t30 = __loadI64($l0 + 5440);
$t31 = ($t30 !== 0);
if ($t31) { break 1; }
__storeI64($l21 + 216, 0);
__storeI64($l21 + 208, $l27);
__storeI32($l21 + 204, 0);
__storeI32($l21 + 200, $l22);
F148::run(($l21 + 200) & 0xFFFFFFFF, $l27, $l27, 2224326369);
$t32 = __loadI32($l21 + 200);
$l22 = $t32;
$t33 = __loadI64($l21 + 208);
$l27 = $t33;
$t34 = __loadI64($l21 + 216);
__storeI64($l0 + 5440, $t34);
__storeI64($l0 + 5432, $l27);
__storeI32($l0 + 5428, 0);
__storeI32($l0 + 5424, $l22);
} while (false);
$l14 = ($l22 + (__mul32((($l26 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
__storeF64((($l14 + 584) & 0xFFFFFFFF), $l20);
__storeF64((($l14 + 576) & 0xFFFFFFFF), $l19);
} while (false);
$t35 = !__ltu64($l26, $l27);
if ($t35) { break 5; }
do {
$t36 = __loadI64($l0 + 5440);
$t37 = ($t36 !== 0);
if ($t37) { break 1; }
__storeI64($l21 + 216, 0);
__storeI64($l21 + 208, $l27);
__storeI32($l21 + 204, 0);
__storeI32($l21 + 200, $l22);
F148::run(($l21 + 200) & 0xFFFFFFFF, $l27, $l27, 2224326369);
$t38 = __loadI32($l21 + 200);
$l22 = $t38;
$t39 = __loadI64($l21 + 208);
$l27 = $t39;
$t40 = __loadI64($l21 + 216);
__storeI64($l0 + 5440, $t40);
__storeI64($l0 + 5432, $l27);
__storeI32($l0 + 5428, 0);
__storeI32($l0 + 5424, $l22);
} while (false);
__storeI328((((($l22 + (__mul32((($l26 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 691) & 0xFFFFFFFF), $l1);
} while (false);
do {
$t41 = (($l11 & 1) === 0);
if ($t41) { break 1; }
F561::run($l0, $l5, ($l21 + 8) & 0xFFFFFFFF);
break 7;
} while (false);
$t42 = __loadI328U($l21 + 111);
__storeI328($l21 + 111, $t42 & 191);
$t43 = __loadI64($l0 + 5456);
$l26 = $t43;
$t44 = __ltu64($l23, $l26);
if ($t44) { break 5; }
F48::run(1112163184, 222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1112163184, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1112163184, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1112163184, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1112163184, 193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t45 = __loadI32($l0 + 5448);
$l11 = $t45;
do {
$t46 = __loadI64($l0 + 5464);
$t47 = ($t46 !== 0);
if ($t47) { break 1; }
__storeI64($l21 + 216, 0);
__storeI64($l21 + 208, $l26);
__storeI32($l21 + 204, 0);
__storeI32($l21 + 200, $l11);
F562::run(($l21 + 200) & 0xFFFFFFFF, $l26, $l26, 2224326369);
$t48 = __loadI32($l21 + 200);
$l11 = $t48;
$t49 = __loadI64($l21 + 208);
$l23 = $t49;
$t50 = __loadI64($l21 + 216);
__storeI64($l0 + 5464, $t50);
__storeI64($l0 + 5456, $l23);
__storeI32($l0 + 5452, 0);
__storeI32($l0 + 5448, $l11);
} while (false);
F703::run(((($l11 + (__mul32($l5, 920))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l8, ($l21 + 8) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l21 + 224) & 0xFFFFFFFF;
}
}
