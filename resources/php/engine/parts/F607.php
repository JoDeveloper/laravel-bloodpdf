<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F607 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
do {
do {
do {
$t0 = __loadI64($l1 + 264);
$l4 = $t0;
$t1 = __loadI32($l0 + 84);
$l5 = $t1;
$t2 = !__ltu64($l5, $l4);
if ($t2) { break 1; }
do {
$t3 = __loadI32($l1 + 256);
$l6 = $t3;
$l7 = ($l6 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t4 = __loadI328U($l7 + 3084);
$t5 = ($t4 !== 2);
if ($t5) { break 1; }
$t6 = __loadF64($l0 + 24);
$s0 = $t6;
return $s0;
} while (false);
do {
$t7 = __loadI64($l2 + 136);
$t8 = __loadI32($l0 + 88);
$l5 = $t8;
$t9 = !__ltu64($l5, $t7);
if ($t9) { break 1; }
$t10 = __loadI32($l2 + 128);
$l5 = ($t10 + (__mul32($l5, 96))) & 0xFFFFFFFF;
$t11 = __loadF64($l5 + 80);
$l8 = $t11;
$t12 = __loadF64($l5 + 64);
$l9 = $t12;
$t13 = __loadF64($l5 + 48);
$l10 = $t13;
$t14 = __loadF64($l5 + 32);
$l11 = $t14;
$t15 = __loadI328U($l0 + 102);
$l12 = $t15;
$t16 = ($l12 !== 6);
if ($t16) { break 3; }
$t17 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l13 = $t17;
$t18 = ($l13 === 0);
if ($t18) { break 3; }
$t19 = __loadI328U($l7 + 3079);
$l14 = ($t19) ? (0.0) : ($l11 + $l9);
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __mul32((($l15 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l13 === $l15);
if ($t20) { break 5; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t21 = __loadI32($l0 + 32);
$l16 = $t21;
$l17 = ($l16 + $l5) & 0xFFFFFFFF;
$t22 = __loadI328U((($l17 + 102) & 0xFFFFFFFF));
$l18 = $t22;
$t23 = ($l18 + 4294967289) & 0xFFFFFFFF;
if ($t23 === 0) { break 3; } elseif ($t23 === 1) { break 2; } elseif ($t23 === 2) { break 9; } elseif ($t23 === 3) { break 6; } else { break 1; }
} while (false);
$t24 = $l18;
if ($t24) { break 8; }
$l17 = ($l16 + $l5) & 0xFFFFFFFF;
$t25 = __loadI32((($l17 + 84) & 0xFFFFFFFF));
$l19 = $t25;
$t26 = !__ltu64($l19, $l4);
if ($t26) { break 3; }
$l19 = ($l6 + (__mul32($l19, 3128))) & 0xFFFFFFFF;
$t27 = __loadI328U((($l19 + 3035) & 0xFFFFFFFF));
$t28 = ($t27 !== 17);
if ($t28) { break 4; }
$t29 = __loadI328U((($l19 + 3094) & 0xFFFFFFFF));
$t30 = ($t29 === 0);
if ($t30) { break 2; }
break 4;
} while (false);
do {
$t31 = __loadI64((($l17 + 40) & 0xFFFFFFFF));
$t32 = ($t31 === 0);
if ($t32) { break 1; }
$t33 = __loadI32($l17 + 32);
$l5 = $t33;
break 6;
} while (false);
$t34 = __loadI328U((($l17 + 103) & 0xFFFFFFFF));
$t35 = ($t34 !== 1);
if ($t35) { break 3; }
$l20 = 20.0;
break 6;
} while (false);
$l15 = __add64($l15, 1);
$t36 = __loadF64($l17 + 24);
$l14 = $l14 + $t36;
continue 8;
} while (false);
F48::run(961735950, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = ($l18 !== 10);
if ($t37) { break 4; }
} while (false);
$l5 = ($l16 + $l5) & 0xFFFFFFFF;
} while (false);
$t38 = __loadF64($l5 + 24);
$l20 = $t38;
} while (false);
$l14 = $l14 + $l20;
$t39 = (((int)(($l14 > (0.0)))) === 0);
if ($t39) { break 6; }
$t40 = __loadF64($l0 + 24);
$t41 = F157::run($t40, $l3);
$t42 = F157::run($l14, $t41);
$l14 = $t42;
break 7;
} while (false);
$l15 = __add64($l15, 1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
F48::run(961735950, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(961735950, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = __loadF64($l0 + 24);
$l14 = $t43;
$t44 = ($l14 <= $l3);
if ($t44) { break 1; }
do {
do {
do {
$t45 = F575::run($l0);
$t46 = $t45 & 1;
if ($t46) { break 1; }
$t47 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$t48 = (((int)(($t47 === 0))) === 0);
if ($t48) { break 2; }
break 3;
} while (false);
$t49 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l15 = $t49;
$t50 = ($l15 === 0);
if ($t50) { break 2; }
$t51 = __loadI32($l7 + 2996);
$l5 = $t51;
$l13 = ((($l5 > 1)) ? $l5 : 1);
$l15 = (__ltu64($l15, $l13)) ? $l15 : $l13;
$l14 = $l11 + $l9;
$t52 = __loadI32($l0 + 32);
$l0 = ($t52 + 24) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t53 = ($l15 === 0);
if ($t53) { break 2; }
$l15 = __add64($l15, -1);
$t54 = __loadF64($l0);
$l14 = $l14 + $t54;
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t55 = F157::run($l14, $l3);
$s0 = $t55;
return $s0;
} while (false);
$t56 = __loadI32($l0 + 32);
$l0 = $t56;
do {
do {
$t57 = (($l12 & 14) !== 4);
if ($t57) { break 1; }
$t58 = F607::run($l0, $l1, $l2, $l3);
$l14 = $t58;
break 2;
} while (false);
$t59 = __loadF64($l0 + 24);
$l14 = $t59;
} while (false);
$t60 = F157::run(($l11 + $l9) + $l14, $l3);
$s0 = $t60;
return $s0;
} while (false);
do {
$t61 = $l12;
if ($t61) { break 1; }
$t62 = F170::run($l7);
$t63 = $t62 & 1;
if ($t63) { break 1; }
$t64 = __loadI64((($l7 + 1936) & 0xFFFFFFFF));
$t65 = ($t64 !== 0);
if ($t65) { break 1; }
$t66 = F549::run($l7);
$t67 = $t66 & 1;
if ($t67) { break 1; }
$t68 = __loadI328U($l7 + 3038);
$t69 = $t68;
if ($t69) { break 1; }
$t70 = __loadF64($l7 + 2792);
$t71 = ($t70 < (0.999));
if ($t71) { break 1; }
do {
$t72 = __loadI3216U($l0 + 100);
$t73 = $t72;
if ($t73) { break 1; }
$t74 = F152::run($l11 + $l9, 0.0);
$t75 = F157::run($l14, $t74);
$s0 = $t75;
return $s0;
} while (false);
do {
do {
$t76 = __loadI328U($l7 + 3050);
$t77 = ($t76 !== 1);
if ($t77) { break 1; }
$t78 = __loadF64($l7 + 2808);
$t79 = __loadF64($l7 + 2816);
$l20 = $t78 * $t79;
break 2;
} while (false);
$t80 = __loadF64($l7 + 2816);
$l20 = $t80;
} while (false);
$l9 = ($l11 + $l9) + $l20;
$t81 = (((int)(($l14 > (($l8 + ($l10 + $l9)) + (0.5))))) === 0);
if ($t81) { break 1; }
$t82 = F157::run($l14, $l9);
$s0 = $t82;
return $s0;
} while (false);
$t83 = F157::run($l14, $l3);
$s0 = $t83;
return $s0;
} while (false);
return $l14;
}
}
