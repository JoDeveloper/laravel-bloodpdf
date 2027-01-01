<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2270 {
public static function run() {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l0 = 0;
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
$l0 = ($__bloodpdfEngineG0 - 1056) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l0;
$t0 = __loadI32(0 + 1298376);
$l1 = $t0;
$t1 = __loadI64(0 + 1296784);
$l2 = $t1;
F57::run(($l0 + 24) & 0xFFFFFFFF, (int)(($l1 === 0)), $l2);
$t2 = __loadI64(0 + 1298144);
$l3 = $t2;
__storeI64($l0 + 16, $l3);
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
__storeI64(0 + 1298144, 0);
} while (false);
__storeI64($l0 + 120, 0);
F2210::run(($l0 + 440) & 0xFFFFFFFF);
__storeI32($l0 + 744, 0);
__storeI64($l0 + 736, 0);
__storeI64($l0 + 728, 0);
__storeI64($l0 + 720, 0);
F2271::run($l0);
$t4 = __loadI64($l0 + 8);
$l4 = $t4;
$t5 = __loadI64($l0);
$l5 = $t5;
do {
do {
do {
do {
$t6 = F2272::run(344, 32);
$l6 = $t6;
$t7 = ($l6 === 0);
if ($t7) { break 1; }
break 2;
} while (false);
$t8 = __loadI64($l0 + 440);
$l7 = $t8;
__copy($__bloodpdfEngineM, ($l0 + 752) & 0xFFFFFFFF, ($l0 + 448) & 0xFFFFFFFF, 304);
break 2;
} while (false);
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t9 = __loadI32(0 + 1297088);
$t10 = $t9;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { continue 2; } elseif ($t10 === 2) { break 3; } else { continue 2; }
} while (false);
$t11 = __loadI32(0 + 1297088);
$l8 = $t11;
__storeI32(0 + 1297088, ($l8) ? $l8 : 1);
$t12 = $l8;
if ($t12) { continue 1; }
break;
}
$t13 = F2272::run(65536, 64);
$l9 = $t13;
$t14 = ($l9 === 0);
if ($t14) { break 3; }
$l10 = ($l9 & 0xFFFFFFFF);
$l8 = $l10;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = __ltu64(65535, $l3);
if ($t15) { break 2; }
__fill($__bloodpdfEngineM, $l8, 0, 65536);
__deadline();
$l8 += 65536;
$l3 = 65536;
continue 1;
}
} while (false);
$l3 = $l9 ^ (__mul64(1296832, -7046029254386353131));
$t16 = F2273::run(__add64($l3, 4354685564936845354));
$l7 = $t16;
__storeI64($l10, 1024);
__storeI64((($l10 + 56) & 0xFFFFFFFF), 5210476010630239282);
$t17 = F2273::run(__add64($l3, -2691343689449507777));
__storeI64((($l10 + 24) & 0xFFFFFFFF), $t17);
__storeI64((($l10 + 16) & 0xFFFFFFFF), $l7);
$t18 = F2274::run($l9);
__storeI64((($l10 + 8) & 0xFFFFFFFF), ($t18 << (20 & 63)) | 1);
__storeI64(0 + 1297096, $l9);
__storeI64(0 + 1297104, 1);
__storeI64(0 + 1297112, 0);
__storeI32(0 + 1297088, 2);
break 2;
} while (false);
$t19 = __loadI64(0 + 1297096);
$l9 = $t19;
$t20 = ($l9 === 0);
if ($t20) { break 3; }
$l10 = ($l9 & 0xFFFFFFFF);
} while (false);
$l3 = 0;
$l11 = 0;
$t21 = __loadI64((($l10 + 56) & 0xFFFFFFFF));
$t22 = ($t21 !== 5210476010630239282);
if ($t22) { break 3; }
$t23 = __loadI64($l10);
$l12 = $t23;
$t24 = ($l12 === 0);
if ($t24) { break 2; }
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t25 = __loadI64(0 + 1297112);
$l11 = $t25;
$l3 = $l11 & 4294967295;
$t26 = ($l3 !== 0);
if ($t26) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = __loadI64(0 + 1297104);
$l3 = $t27;
$t28 = !__ltu64($l3, $l12);
if ($t28) { break 9; }
$t29 = __loadI64(0 + 1297104);
$l7 = $t29;
__storeI64(0 + 1297104, (($l7 === $l3)) ? (__add64($l3, 1)) : $l7);
$t30 = ($l7 !== $l3);
if ($t30) { continue 1; }
break;
}
$t31 = ($l3 === 0);
if ($t31) { break 8; }
$l7 = __add64($l9, ($l3 << (6 & 63)));
break 3;
} while (false);
$l7 = __add64($l9, ($l3 << (6 & 63)));
$t32 = __ltu64($l7, $l9);
if ($t32) { break 3; }
$l13 = __add64($l7, 48);
$t33 = __ltu64($l13, $l7);
if ($t33) { break 4; }
$t34 = __loadI6432U((($l13 & 0xFFFFFFFF)));
$t35 = __loadI64(0 + 1297112);
$l13 = $t35;
$l8 = (int)(($l13 === $l11));
__storeI64(0 + 1297112, ($l8) ? (__add64((($l11 & -4294967296) | $t34), 4294967296)) : $l13);
$t36 = ($l8 === 0);
if ($t36) { continue 1; }
break;
}
} while (false);
$t37 = ((int)(__ltu64($l7, $l9))) & 1;
if ($t37) { break 3; }
do {
do {
$t38 = __loadI64((($l7 & 0xFFFFFFFF)));
$l7 = $t38;
$t39 = __ltu64(65535, $l7);
if ($t39) { break 1; }
$t40 = __loadI64((($l10 + 8) & 0xFFFFFFFF));
$l11 = $t40;
$t41 = ($l11 !== 0);
if ($t41) { break 2; }
$t42 = F2274::run($l9);
$l11 = ($t42 << (20 & 63)) | 1;
break 2;
} while (false);
$l11 = __shru64($l7, 16);
} while (false);
$t43 = (($l11 & 1048575) === 0);
if ($t43) { break 5; }
break 6;
} while (false);
F45::run(137618537, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(137618537, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(210963326, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32(0 + 1297088, 0);
} while (false);
$l3 = 0;
$l11 = 0;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t44 = ($l3 !== 0);
if ($t44) { break 1; }
$l3 = __add64($l6, -8);
$t45 = __ltu64($l6, $l3);
if ($t45) { break 2; }
$t46 = __loadI32((($l3 & 0xFFFFFFFF)));
F16::run($t46);
$t47 = __loadI64($l0 + 440);
$l7 = $t47;
__copy($__bloodpdfEngineM, ($l0 + 752) & 0xFFFFFFFF, ($l0 + 448) & 0xFFFFFFFF, 304);
break 12;
} while (false);
$l8 = ($l6 & 0xFFFFFFFF);
__storeI64($l8 + 24, 8);
__storeI64($l8 + 16, 312);
__storeI64($l8 + 8, $l11);
__storeI64($l8, 4777280506599853908);
$l8 = 1;
$t48 = (1 === 0);
if ($t48) { break 2; }
__copy($__bloodpdfEngineM, ((__add64($l6, 32)) & 0xFFFFFFFF), ($l0 + 440) & 0xFFFFFFFF, 312);
$l10 = 0;
$l7 = 0;
$t49 = __loadI64(0 + 1297096);
$l9 = $t49;
$t50 = ($l9 === 0);
if ($t50) { break 12; }
$l14 = ($l9 & 0xFFFFFFFF);
$t51 = __loadI64((($l14 + 56) & 0xFFFFFFFF));
$t52 = ($t51 !== 5210476010630239282);
if ($t52) { break 12; }
$t53 = __loadI64($l14);
$t54 = !__ltu64($l3, $t53);
if ($t54) { break 12; }
$l7 = __add64($l9, ($l3 << (6 & 63)));
$t55 = __ltu64($l7, $l9);
if ($t55) { break 3; }
$t56 = F2275::run();
$l13 = $t56;
$l9 = __add64($l7, 8);
$t57 = __ltu64($l9, $l7);
if ($t57) { break 4; }
__storeI64((($l9 & 0xFFFFFFFF)), $l6);
$l9 = __add64($l7, 16);
$t58 = __ltu64($l9, $l7);
if ($t58) { break 5; }
__storeI64((($l9 & 0xFFFFFFFF)), 312);
$l9 = __add64($l7, 24);
$t59 = __ltu64($l9, $l7);
if ($t59) { break 6; }
__storeI64((($l9 & 0xFFFFFFFF)), $l5);
$l9 = __add64($l7, 32);
$t60 = __ltu64($l9, $l7);
if ($t60) { break 7; }
__storeI64((($l9 & 0xFFFFFFFF)), $l4);
$l9 = __add64($l7, 40);
$t61 = __ltu64($l9, $l7);
if ($t61) { break 8; }
__storeI64((($l9 & 0xFFFFFFFF)), $l13);
$l9 = __add64($l7, 48);
$t62 = __ltu64($l9, $l7);
if ($t62) { break 9; }
__storeI64((($l9 & 0xFFFFFFFF)), 8);
$l9 = __add64($l7, 56);
$t63 = __ltu64($l9, $l7);
if ($t63) { break 10; }
__storeI64((($l9 & 0xFFFFFFFF)), 4777280506599853908);
$t64 = ($l7 & 0xFFFFFFFF);
$l7 = $l11 << (16 & 63);
__storeI64($t64, $l7 | 1);
$t65 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
$t66 = $l7 | $l3;
$l3 = $t65;
$t67 = __loadI64((($l14 + 24) & 0xFFFFFFFF));
$l11 = $t67;
$t68 = F2276::run($t66, $l3, $l11);
$l7 = $t68;
$t69 = ($l7 !== 0);
if ($t69) { break 12; }
$t70 = F2276::run(0, $l3, $l11);
$l7 = $t70;
break 12;
} while (false);
F45::run(552677431, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(496015838, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 1;
$l8 = 0;
} while (false);
__storeI64($l0 + 128, $l7);
__storeI328($l0 + 120, $l10);
__copy($__bloodpdfEngineM, ($l0 + 136) & 0xFFFFFFFF, ($l0 + 752) & 0xFFFFFFFF, 304);
do {
$t71 = $l8;
if ($t71) { break 1; }
F2277::run(($l0 + 120) & 0xFFFFFFFF);
$l7 = 0;
} while (false);
do {
$t72 = __loadI32(0 + 1298376);
$t73 = ($t72 === 0);
if ($t73) { break 1; }
do {
do {
$t74 = __loadI32(0 + 1296776);
$t75 = $t74;
if ($t75) { break 1; }
__storeI64(0 + 1296784, $l2);
break 2;
} while (false);
F55::run($l2);
} while (false);
$t76 = $l1;
if ($t76) { break 1; }
F56::run();
} while (false);
F58::run(($l0 + 24) & 0xFFFFFFFF);
do {
$t77 = __loadI64(0 + 1298144);
$t78 = __loadI64($l0 + 16);
$l3 = $t78;
$t79 = ($t77 === $l3);
if ($t79) { break 1; }
__storeI64(0 + 1298144, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l0 + 1056) & 0xFFFFFFFF;
return $l7;
}
}
