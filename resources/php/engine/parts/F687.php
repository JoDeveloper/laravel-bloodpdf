<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F687 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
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
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0;
$l14 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 5256);
$t1 = __loadI32($l1 + 84);
$l15 = $t1;
$t2 = !__ltu64($l15, $t0);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 6848);
$l16 = $t3;
$t4 = __loadI32($l0 + 5248);
$t5 = __loadI328U((((($t4 + (__mul32($l15, 3128))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF));
$l17 = $t5;
$t6 = __loadI32($l0 + 6304);
$t7 = __loadI64($l0 + 6312);
$l18 = $t7;
$l15 = (($l18 === 0)) ? 1298368 : $t6;
F413::run($l14, $l1, ($l0 + 5832) & 0xFFFFFFFF, $l15, $l18);
$l19 = ($l16 + 1) & 0xFFFFFFFF;
$l20 = (int)(($l19 === 0));
do {
do {
$t8 = F618::run($l1, ($l0 + 4992) & 0xFFFFFFFF, $l15, $l18);
$l21 = $t8;
$t9 = (($l21 & 1) === 0);
if ($t9) { break 1; }
$t10 = $l20;
if ($t10) { break 4; }
$l22 = $l3;
$l23 = $l16;
$l24 = __sub64($l22, $l23);
$t11 = __loadI32($l0 + 6328);
$l15 = ((((__mul32($l3, 920)) + $t11) & 0xFFFFFFFF) + 856) & 0xFFFFFFFF;
$l25 = __sub64($l22, (((($l3 > $l19)) ? $l3 : $l19)));
$t12 = __loadI64($l0 + 6336);
$l18 = $t12;
$l26 = __sub64($l22, ((__ltu64($l22, $l18)) ? $l18 : $l22));
$t13 = __loadF64($l0 + 6784);
$l27 = $t13;
$t14 = __loadF64($l0 + 6800);
$l28 = $t14;
$t15 = __loadF64($l0 + 6792);
$l29 = $t15;
$l18 = 0;
$l30 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l25 === $l18);
if ($t16) { break 3; }
$t17 = ($l26 === $l18);
if ($t17) { break 6; }
$l31 = (($l18 === 0)) ? $l4 : $l29;
$l32 = $l27;
do {
$t18 = ($l24 === $l18);
if ($t18) { break 1; }
$t19 = __loadF64($l15);
$l32 = $t19 - $l28;
} while (false);
$l18 = __add64($l18, -1);
$l15 = ($l15 + 920) & 0xFFFFFFFF;
$t20 = F152::run(0.0, $l32 - $l31);
$l30 = $l30 + $t20;
continue 1;
}
} while (false);
$t21 = $l20;
if ($t21) { break 5; }
$l23 = $l16;
$l22 = $l3;
$l30 = 0.0;
} while (false);
$l33 = __sub64(0, $l22);
$l34 = __sub64(0, $l23);
$l18 = ((($l13 > $l3)) ? $l13 : $l3);
$l35 = $l19;
$t22 = __loadF64($l14 + 16);
$l36 = $t22;
$t23 = __loadF64($l14);
$l37 = $t23;
$l20 = $l10 & 1;
$l38 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = __add64($l18, -1);
$l24 = __sub64(0, ((__ltu64($l35, $l18)) ? $l18 : $l35));
$t24 = __loadI64($l0 + 6336);
$l26 = $t24;
$l23 = __sub64(0, ((__ltu64($l26, $l18)) ? $l18 : $l26));
$t25 = __loadI32($l0 + 6328);
$l15 = ((($t25 + (__mul32((($l18 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF;
$t26 = __loadF64($l0 + 6784);
$l27 = $t26;
$t27 = __loadF64($l0 + 6800);
$l28 = $t27;
$t28 = __loadF64($l0 + 6792);
$l29 = $t28;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = $l25;
$t29 = ((__add64($l24, $l18)) === -1);
if ($t29) { break 2; }
$t30 = ((__add64($l23, $l18)) === -1);
if ($t30) { break 8; }
$l13 = (int)(((__add64($l33, $l18)) === -1));
$l31 = ($l13) ? $l4 : $l29;
$l32 = $l27;
do {
$l39 = (int)(((__add64($l34, $l18)) === -1));
$t31 = $l39;
if ($t31) { break 1; }
$t32 = __loadF64((($l15 + 256) & 0xFFFFFFFF));
$l32 = $t32 - $l28;
} while (false);
$t33 = F152::run(0.0, $l32 - $l31);
$l32 = $t33;
$l25 = __add64($l18, 1);
$l26 = __sub64($l25, $l22);
$t34 = __ltu64($l25, $l26);
if ($t34) { break 9; }
do {
do {
$t35 = !__ltu64($l26, $l7);
if ($t35) { break 1; }
$t36 = __loadI64((($l6 + (((($l26 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t36;
break 2;
} while (false);
$l26 = ($l13) ? $l5 : 0;
} while (false);
$l19 = 0;
do {
$t37 = ($l20 === 0);
if ($t37) { break 1; }
$t38 = __loadI64($l15);
$l19 = (int)(__ltu64($l26, $t38));
} while (false);
do {
$t39 = ($l32 > (0.0));
if ($t39) { break 1; }
$l15 = ($l15 + 920) & 0xFFFFFFFF;
$t40 = ($l19 === 0);
if ($t40) { continue 2; }
} while (false);
break;
}
$l18 = __add64($l18, 2);
F736::run($l0, $l1, $l37, $l36, $l2, ($l25 & 0xFFFFFFFF), $l31, $l32, $l26, $l8, $l9, $l10, $l17, $l13 | $l17, $l39 | $l17, $l11, $l12, (int)(($l16 > $l3)), $l21, $l38, $l30);
$l38 = $l38 + $l32;
continue 2;
} while (false);
break;
}
$__bloodpdfEngineG0 = ($l14 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(635111366, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(635111366, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(635111366, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(635111366, 94);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(635111366, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(635111366, 139);
throw new \RuntimeException('wasm trap: unreachable');
}
}
