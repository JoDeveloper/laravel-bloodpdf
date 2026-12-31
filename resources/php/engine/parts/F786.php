<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F786 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
$l11 = __sub64($l5, $l4);
$t0 = __ltu64($l5, $l11);
if ($t0) { break 1; }
do {
$t1 = __loadI328U($l1);
$l12 = $t1;
$l13 = $l12 & 1;
$t2 = __ltu64((__add64($l13, $l11)), $l13);
if ($t2) { break 1; }
$l14 = __add64($l8, 4);
$l15 = $l9 + (0.5);
$l16 = __sub64($l4, (__add64($l5, $l13)));
$l17 = ($l10 + 152) & 0xFFFFFFFF;
$l18 = -1.0;
$l12 = $l12 & 255;
$l13 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t3 = ((__add64($l16, $l13)) === 0);
if ($t3) { break 1; }
$l11 = __add64($l4, $l13);
$l24 = ((int)(($l12 !== 0))) & ((int)(($l13 === 0)));
do {
$t4 = $l12;
if ($t4) { break 1; }
$l8 = $l11;
break 4;
} while (false);
$l8 = __add64($l11, -1);
$t5 = __ltu64($l11, $l8);
if ($t5) { break 2; }
$t6 = ($l24 === 0);
if ($t6) { break 3; }
__copy($__bloodpdfEngineM, $l10, $l1, 112);
$t7 = __loadI328U($l10);
$t8 = ($t7 === 1);
if ($t8) { break 4; }
break 5;
} while (false);
do {
$t9 = (($l21 & ((int)(($l20 > (0.0))))) !== 1);
if ($t9) { break 1; }
$l22 = $l20 + $l22;
$t10 = (((int)(($l22 > $l15))) === 0);
if ($t10) { break 1; }
$l22 = $l22 - $l9;
$l18 = (($l18 < (0.0))) ? $l22 : ((($l22 < $l18)) ? $l22 : $l18);
} while (false);
__storeF64($l0 + 8, $l18);
__storeI64($l0, $l23);
$__bloodpdfEngineG0 = ($l10 + 256) & 0xFFFFFFFF;
return;
} while (false);
F38::run(188312764, 37);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = __ltu64($l8, $l3);
if ($t11) { break 1; }
F41::run(188312764, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, $l10, ($l2 + (__mul32((($l8 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF, 112);
$t12 = __loadI328U($l10);
$t13 = ($t12 !== 1);
if ($t13) { break 2; }
} while (false);
F867::run($l10);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 144) & 0xFFFFFFFF, $l10, 112);
$l13 = __add64($l13, 1);
$t14 = __loadI328U($l10 + 144);
$t15 = ($t14 === 0);
if ($t15) { continue 1; }
do {
do {
do {
do {
$t16 = __loadI64($l6 + 264);
$t17 = __loadI32($l10 + 236);
$l25 = $t17;
$t18 = !__ltu64($l25, $t16);
if ($t18) { break 1; }
$t19 = __loadI32($l6 + 256);
$l26 = $t19;
$t20 = __loadF64($l10 + 176);
$l27 = $t20;
$t21 = __loadI32($l10 + 240);
F233::run(($l10 + 112) & 0xFFFFFFFF, $t21, $l7);
$l25 = ($l26 + (__mul32($l25, 2936))) & 0xFFFFFFFF;
$l28 = 0.0;
$l26 = 0;
$t22 = (($l21 & 1) === 0);
if ($t22) { break 3; }
do {
do {
$t23 = __loadI328U($l25 + 2896);
$t24 = ($t23 === 7);
if ($t24) { break 1; }
$t25 = (($l19 & 255) !== 7);
if ($t25) { break 2; }
} while (false);
$l23 = __add64($l23, 1);
$t26 = ($l23 === 0);
if ($t26) { break 3; }
$l22 = 0.0;
break 4;
} while (false);
$l26 = 1;
$t27 = __loadF64($l10 + 112);
$t28 = F784::run($l20, $t27);
$l20 = $t28;
break 4;
} while (false);
F41::run(188312764, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(188312764, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l20 = 0.0;
} while (false);
do {
$t29 = $l24;
if ($t29) { break 1; }
$t30 = __loadI328U($l25 + 2897);
$t31 = __loadF64($l10 + 128);
$t32 = F787::run($l2, $l3, $l8, $l5, $t30, $t31, $l6, $l7, $l9);
$l28 = $t32;
} while (false);
$t33 = F785::run($l17, $l6, $l7);
$l24 = ((int)(($l28 <= (0.0)))) & $t33;
F364::run($l10);
do {
do {
do {
$t34 = ($l26 === 0);
if ($t34) { break 1; }
do {
$l29 = $l27 + ($l22 + $l20);
$l28 = $l29 + $l28;
$t35 = ($l28 > $l15);
if ($t35) { break 1; }
$l22 = $l29;
break 4;
} while (false);
do {
$t36 = ($l24 === 0);
if ($t36) { break 1; }
$l22 = ($l9 - $l22) - $l20;
$t37 = (((int)(($l22 > (0.5)))) === 0);
if ($t37) { break 1; }
$t38 = (((int)(($l22 < ($l27 + (-0.5))))) === 0);
if ($t38) { break 1; }
$l22 = $l27 - $l22;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = (((int)(($l22 > $l15))) === 0);
if ($t39) { break 2; }
$t40 = __ltu64($l14, $l23);
if ($t40) { break 2; }
$l22 = $l22 - $l9;
$l23 = __add64($l23, 1);
continue 1;
}
} while (false);
$l23 = __add64($l23, 1);
$t41 = ($l23 !== 0);
if ($t41) { break 4; }
F38::run(188312764, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = __add64($l23, 1);
$t42 = ($l23 === 0);
if ($t42) { break 2; }
$l22 = $l28 - $l9;
$l18 = (($l18 < (0.0))) ? $l22 : ((($l22 < $l18)) ? $l22 : $l18);
$l22 = $l27;
break 3;
} while (false);
do {
do {
$t43 = (($l24 & (((int)(($l9 > (0.5)))) & ((int)(($l27 > $l15))))) !== 1);
if ($t43) { break 1; }
$l22 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = $l22 - $l9;
$t44 = (((int)(($l22 > $l15))) === 0);
if ($t44) { break 3; }
$t45 = __ltu64($l14, $l23);
if ($t45) { break 3; }
$l23 = __add64($l23, 1);
continue 1;
}
} while (false);
$l22 = $l27 + ($l22 + $l20);
break 3;
} while (false);
$l23 = __add64($l23, 1);
$t46 = ($l23 !== 0);
if ($t46) { break 2; }
F38::run(188312764, 299);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(188312764, 244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t47 = __loadI328U($l25 + 2897);
$l19 = $t47;
$l21 = 1;
$t48 = __loadF64($l10 + 128);
$l20 = $t48;
continue 1;
}
} while (false);
F38::run(188312764, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(188312764, 19);
throw new \RuntimeException('wasm trap: unreachable');
}
}
