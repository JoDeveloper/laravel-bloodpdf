<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F380 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
do {
do {
do {
do {
do {
$t0 = __loadI64($l1 + 264);
$t1 = __loadI32($l0 + 84);
$l4 = $t1;
$t2 = !__ltu64($l4, $t0);
if ($t2) { break 1; }
$t3 = __loadF64($l0 + 24);
$l5 = $t3;
do {
$t4 = __loadI32($l1 + 256);
$l4 = ($t4 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t5 = __loadI328U($l4 + 2898);
$t6 = ($t5 === 2);
if ($t6) { break 1; }
$t7 = ($l5 <= $l3);
if ($t7) { break 1; }
do {
do {
$t8 = __loadI64($l2 + 136);
$t9 = __loadI32($l0 + 88);
$l1 = $t9;
$t10 = !__ltu64($l1, $t8);
if ($t10) { break 1; }
$t11 = __loadI32($l2 + 128);
$l1 = ($t11 + (__mul32($l1, 96))) & 0xFFFFFFFF;
$t12 = __loadF64($l1 + 80);
$l6 = $t12;
$t13 = __loadF64($l1 + 64);
$l7 = $t13;
$t14 = __loadF64($l1 + 48);
$l8 = $t14;
$t15 = __loadF64($l1 + 32);
$l9 = $t15;
do {
$t16 = F777::run($l0);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
$t18 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l10 = $t18;
$t19 = ($l10 === 0);
if ($t19) { break 1; }
$t20 = __loadI32($l4 + 2812);
$l1 = $t20;
$l11 = ((($l1 > 1)) ? $l1 : 1);
$l10 = (__ltu64($l10, $l11)) ? $l10 : $l11;
$l5 = $l9 + $l7;
$t21 = __loadI32($l0 + 32);
$l0 = ($t21 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l10 === 0);
if ($t22) { break 4; }
$l10 = __add64($l10, -1);
$t23 = __loadF64($l0);
$l5 = $l5 + $t23;
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t24 = __loadI328U($l0 + 102);
$l1 = $t24;
$t25 = ($l1 !== 6);
if ($t25) { break 5; }
$t26 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l11 = $t26;
$t27 = ($l11 === 0);
if ($t27) { break 8; }
$l5 = 0.0;
$l10 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = __mul32((($l10 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l11 === $l10);
if ($t28) { break 4; }
do {
do {
do {
do {
$t29 = __loadI32($l0 + 32);
$l4 = $t29;
$l12 = ($l4 + $l1) & 0xFFFFFFFF;
$t30 = __loadI328U((($l12 + 102) & 0xFFFFFFFF));
$l2 = $t30;
$t31 = ($l2 + 4294967289) & 0xFFFFFFFF;
if ($t31 === 0) { break 1; } elseif ($t31 === 1) { break 2; } elseif ($t31 === 2) { break 3; } elseif ($t31 === 3) { break 7; } else { break 3; }
} while (false);
$l10 = __add64($l10, 1);
$t32 = __loadF64($l12 + 24);
$l5 = $l5 + $t32;
continue 5;
} while (false);
do {
$l4 = ($l4 + $l1) & 0xFFFFFFFF;
$t33 = __loadI64((($l4 + 40) & 0xFFFFFFFF));
$t34 = ($t33 === 0);
if ($t34) { break 1; }
$t35 = __loadI32($l12 + 32);
$t36 = __loadF64($t35 + 24);
$l5 = $l5 + $t36;
break 7;
} while (false);
do {
$t37 = __loadI328U((($l4 + 103) & 0xFFFFFFFF));
$t38 = ($t37 !== 1);
if ($t38) { break 1; }
$l5 = $l5 + (20.0);
break 7;
} while (false);
$t39 = ($l2 === 10);
if ($t39) { break 2; }
} while (false);
$l10 = __add64($l10, 1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
$l12 = $l4;
} while (false);
$t40 = __loadF64($l12 + 24);
$l5 = $l5 + $t40;
} while (false);
$t41 = (((int)(($l5 > (0.0)))) === 0);
if ($t41) { break 6; }
$t42 = F54::run($l5, $l3);
$s0 = $t42;
return $s0;
} while (false);
F41::run(961735950, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = F54::run($l5, $l3);
$l5 = $t43;
} while (false);
$s0 = $l5;
return $s0;
} while (false);
F41::run(961735950, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t44 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$t45 = ($t44 === 0);
if ($t45) { break 2; }
} while (false);
$t46 = __loadI32($l0 + 32);
$t47 = __loadF64($t46 + 24);
$t48 = F54::run(($l9 + $l7) + $t47, $l3);
$s0 = $t48;
return $s0;
} while (false);
$t49 = $l1;
if ($t49) { break 1; }
$t50 = F279::run($l4);
$t51 = $t50 & 1;
if ($t51) { break 1; }
$t52 = __loadI64((($l4 + 1832) & 0xFFFFFFFF));
$t53 = ($t52 !== 0);
if ($t53) { break 1; }
$t54 = F756::run($l4);
$t55 = $t54 & 1;
if ($t55) { break 1; }
$t56 = __loadI328U($l4 + 2854);
$t57 = $t56;
if ($t57) { break 1; }
$t58 = __loadF64($l4 + 2616);
$t59 = ($t58 < (0.999));
if ($t59) { break 1; }
do {
$t60 = __loadI3216U($l0 + 100);
$t61 = $t60;
if ($t61) { break 1; }
$l3 = 0.0;
do {
$l7 = $l9 + $l7;
$t62 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l7))[1]) & 9223372036854775807));
if ($t62) { break 1; }
$l3 = $l7;
$t63 = ($l7 > (0.0));
if ($t63) { break 1; }
$l3 = 0.0;
} while (false);
$t64 = F54::run($l5, $l3);
$s0 = $t64;
return $s0;
} while (false);
do {
do {
$t65 = __loadI328U($l4 + 2866);
$t66 = ($t65 !== 1);
if ($t66) { break 1; }
$t67 = __loadF64($l4 + 2632);
$t68 = __loadF64($l4 + 2640);
$l13 = $t67 * $t68;
break 2;
} while (false);
$t69 = __loadF64($l4 + 2640);
$l13 = $t69;
} while (false);
$l7 = ($l9 + $l7) + $l13;
$t70 = (((int)(($l5 > (($l6 + ($l8 + $l7)) + (0.5))))) === 0);
if ($t70) { break 1; }
$t71 = F54::run($l5, $l7);
$s0 = $t71;
return $s0;
} while (false);
$t72 = F54::run($l5, $l3);
return $t72;
}
}
