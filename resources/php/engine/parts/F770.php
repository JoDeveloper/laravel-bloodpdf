<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F770 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 5256);
$l4 = $t0;
$t1 = __loadI32($l1 + 84);
$l5 = $t1;
$t2 = !__ltu64($l5, $l4);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 5248);
$l6 = $t3;
$l7 = ($l6 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t4 = __loadI328U((($l7 + 3084) & 0xFFFFFFFF));
$l5 = $t4;
$t5 = F720::run($l0, $l1);
$l8 = $t5;
$t6 = ($l3 > 7);
if ($t6) { break 3; }
$t7 = ($l8 === 0);
if ($t7) { break 3; }
$t8 = __loadI328U($l1 + 102);
$l9 = $t8;
$t9 = F582::run($l9);
$t10 = $t9 & 1;
if ($t10) { break 3; }
do {
$t11 = (($l5 & 255) !== 2);
if ($t11) { break 1; }
$t12 = (($l2 & 1) === 0);
if ($t12) { break 7; }
} while (false);
$t13 = __loadI64($l0 + 5968);
$l10 = $t13;
$t14 = __loadI32($l1 + 88);
$l5 = $t14;
$l11 = $l5;
$t15 = (($l9 & 255) !== 6);
if ($t15) { break 2; }
do {
$t16 = !__ltu64($l11, $l10);
if ($t16) { break 1; }
$t17 = __loadI32($l0 + 5960);
$l12 = $t17;
$l5 = ($l12 + (__mul32($l5, 96))) & 0xFFFFFFFF;
$t18 = __loadF64($l5 + 32);
$t19 = __loadF64($l5 + 64);
$l13 = $t18 + $t19;
$l14 = ($l3 + 1) & 0xFFFFFFFF;
$l9 = ($l4 & 0xFFFFFFFF);
$t20 = __loadI64($l1 + 40);
$l8 = $t20;
$l15 = 0.0;
$l2 = 0;
$l3 = 0;
$l16 = 0.0;
$l17 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t21 = ($l8 === 0);
if ($t21) { break 1; }
do {
do {
do {
do {
$t22 = __loadI32($l1 + 32);
$l5 = ($t22 + $l3) & 0xFFFFFFFF;
$t23 = __loadI328U((($l5 + 102) & 0xFFFFFFFF));
$t24 = ($t23 + 4294967289) & 0xFFFFFFFF;
if ($t24 === 0) { break 1; } elseif ($t24 === 1) { break 2; } elseif ($t24 === 2) { break 11; } elseif ($t24 === 3) { break 3; } else { break 4; }
} while (false);
$t25 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
$l16 = $l16 + $t25;
break 10;
} while (false);
$t26 = $l2 & 1;
if ($t26) { break 8; }
do {
$t27 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
$t28 = (((int)(($t27 === 0))) === 0);
if ($t28) { break 1; }
$l2 = 0;
break 10;
} while (false);
$t29 = __loadI32((($l5 + 32) & 0xFFFFFFFF));
$l5 = $t29;
$t30 = F763::run($l5);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 7; }
$t32 = __loadI64($l5 + 40);
$t33 = ($t32 !== 1);
if ($t33) { break 7; }
$t34 = __loadI32($l5 + 32);
$l7 = $t34;
$t35 = __loadI64((($l7 + 40) & 0xFFFFFFFF));
$t36 = ($t35 === 0);
if ($t36) { break 7; }
$l2 = 1;
$t37 = __loadF64($l5 + 24);
$t38 = F770::run($l0, $l7, 1, $l14);
$t39 = F157::run($t37, $t38);
$l15 = $t39;
break 9;
} while (false);
$t40 = $l2 & 1;
if ($t40) { break 7; }
$t41 = F763::run($l5);
$t42 = (($t41 & 1) === 0);
if ($t42) { break 5; }
$t43 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
$t44 = ($t43 !== 1);
if ($t44) { break 5; }
$t45 = __loadI32((($l5 + 32) & 0xFFFFFFFF));
$l7 = $t45;
$t46 = __loadI64((($l7 + 40) & 0xFFFFFFFF));
$t47 = ($t46 === 0);
if ($t47) { break 5; }
$l2 = 1;
$t48 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
$t49 = F770::run($l0, $l7, 1, $l14);
$t50 = F157::run($t48, $t49);
$l15 = $t50;
break 8;
} while (false);
$t51 = __loadI32((($l5 + 84) & 0xFFFFFFFF));
$l7 = $t51;
$t52 = ($l7 >= $l9);
if ($t52) { break 2; }
$t53 = __loadI328U((((($l6 + (__mul32($l7, 3128))) & 0xFFFFFFFF) + 3094) & 0xFFFFFFFF));
$t54 = $t53;
if ($t54) { break 7; }
$t55 = __loadI32((($l5 + 88) & 0xFFFFFFFF));
$l7 = $t55;
$t56 = !__ltu64($l7, $l10);
if ($t56) { break 3; }
$l7 = ($l12 + (__mul32($l7, 96))) & 0xFFFFFFFF;
$t57 = __loadF64($l7);
$t58 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
$t59 = __loadF64($l7 + 16);
$l17 = (($l17 + $t57) + $t58) + $t59;
break 7;
} while (false);
$t60 = __loadF64($l1 + 24);
$l18 = $t60;
$l16 = $l15 + ($l16 + ($l13 + $l17));
$t61 = (((int)(($l16 > (0.0)))) === 0);
if ($t61) { break 13; }
$t62 = F157::run($l16, $l18);
$s0 = $t62;
return $s0;
} while (false);
F48::run(1915250503, 216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915250503, 226);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t63 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
$l15 = $t63;
break 2;
} while (false);
$t64 = __loadF64($l5 + 24);
$l15 = $t64;
} while (false);
$l2 = 1;
} while (false);
$l8 = __add64($l8, -1);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1915250503, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915250503, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t65 = !__ltu64($l11, $l10);
if ($t65) { break 1; }
$t66 = __loadI32($l0 + 5960);
$l6 = $t66;
$l5 = ($l6 + (__mul32($l5, 96))) & 0xFFFFFFFF;
$t67 = __loadF64($l5 + 32);
$t68 = __loadF64($l5 + 64);
$l16 = $t67 + $t68;
$t69 = __loadF64($l5 + 48);
$t70 = __loadF64($l5 + 80);
$t71 = __loadI328U((($l7 + 3085) & 0xFFFFFFFF));
$l18 = $l16 + (($t71) ? ($t69 + $t70) : (0.0));
do {
$t72 = F626::run($l1, $l8);
$t73 = (($t72 & 1) === 0);
if ($t73) { break 1; }
$t74 = __loadI32((($l7 + 2996) & 0xFFFFFFFF));
$l3 = $t74;
$l4 = ((($l3 > 1)) ? $l3 : 1);
$t75 = !__ltu64($l4, $l8);
if ($t75) { break 6; }
$t76 = __loadI64($l1 + 40);
$l8 = $t76;
$l16 = 0.0;
$l3 = 24;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l4 === 0);
if ($t77) { break 2; }
$t78 = ($l8 === 0);
if ($t78) { break 5; }
$l4 = __add64($l4, -1);
$l8 = __add64($l8, -1);
$t79 = __loadI32($l1 + 32);
$t80 = __loadF64((($t79 + $l3) & 0xFFFFFFFF));
$l16 = $l16 + $t80;
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$s0 = $l18 + $l16;
return $s0;
} while (false);
$t81 = __loadI64($l1 + 40);
$t82 = ($t81 === 0);
if ($t82) { break 3; }
$t83 = __loadI32($l1 + 32);
$l5 = $t83;
do {
do {
$t84 = (($l2 & 1) === 0);
if ($t84) { break 1; }
$t85 = __loadI32($l5 + 88);
$l1 = $t85;
$t86 = !__ltu64($l1, $l10);
if ($t86) { break 6; }
$t87 = __loadF64((($l6 + (__mul32($l1, 96))) & 0xFFFFFFFF));
$l16 = $t87;
break 2;
} while (false);
$t88 = __loadF64($l5 + 8);
$t89 = __loadF64($l1 + 8);
$l16 = $t88 - ($l16 + $t89);
} while (false);
$t90 = F770::run($l0, $l5, 0, ($l3 + 1) & 0xFFFFFFFF);
$s0 = ($l18 + $l16) + $t90;
return $s0;
} while (false);
F48::run(1915250503, 272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915250503, 345);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915250503, 357);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1915250503, 364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t91 = (($l2 & 1) === 0);
if ($t91) { break 4; }
break 2;
} while (false);
$t92 = (($l2 & 1) === 0);
if ($t92) { break 3; }
$t93 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$t94 = ($t93 === 0);
if ($t94) { break 3; }
} while (false);
$t95 = F769::run($l0, $l1);
$l18 = $t95;
} while (false);
$s0 = $l18;
return $s0;
} while (false);
$t96 = __loadF64($l1 + 24);
return $t96;
}
}
