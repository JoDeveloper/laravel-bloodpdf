<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1820 {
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
$l0 = ($__bloodpdfEngineG0 - 1056) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l0;
$t0 = __loadI32(0 + 437384);
$l1 = $t0;
$t1 = __loadI64(0 + 435720);
$l2 = $t1;
F51::run(($l0 + 24) & 0xFFFFFFFF, (int)(($l1 === 0)), $l2);
$t2 = __loadI64(0 + 437088);
$l3 = $t2;
__storeI64($l0 + 16, $l3);
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
__storeI64(0 + 437088, 0);
} while (false);
F458::run(($l0 + 440) & 0xFFFFFFFF);
__storeI32($l0 + 744, 0);
__storeI64($l0 + 736, 0);
__storeI64($l0 + 728, 0);
__storeI64($l0 + 720, 0);
F615::run($l0);
$t4 = __loadI64($l0 + 8);
$l4 = $t4;
$t5 = __loadI64($l0);
$l5 = $t5;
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
do {
do {
do {
do {
do {
do {
do {
$t6 = F1821::run(344, 32);
$l6 = $t6;
$t7 = ($l6 === 0);
if ($t7) { break 1; }
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = __loadI32(0 + 436032);
$t9 = $t8;
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { continue 2; } elseif ($t9 === 2) { break 3; } else { continue 2; }
} while (false);
$t10 = __loadI32(0 + 436032);
$l7 = $t10;
__storeI32(0 + 436032, ($l7) ? $l7 : 1);
$t11 = $l7;
if ($t11) { continue 1; }
break;
}
do {
do {
$t12 = F1821::run(65536, 64);
$l8 = $t12;
$t13 = ($l8 === 0);
if ($t13) { break 1; }
$l9 = ($l8 & 0xFFFFFFFF);
$l7 = $l9;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = __ltu64(65535, $l3);
if ($t14) { break 3; }
__fill($__bloodpdfEngineM, $l7, 0, 65536);
__deadline();
$l7 += 65536;
$l3 = 65536;
continue 1;
}
} while (false);
__storeI32(0 + 436032, 0);
break 8;
} while (false);
__storeI64($l9, 1024);
__storeI64((($l9 + 56) & 0xFFFFFFFF), 5210476010630239315);
$t15 = F1822::run($l8);
__storeI64((($l9 + 8) & 0xFFFFFFFF), ($t15 << (20 & 63)) | 1);
__storeI64(0 + 436040, $l8);
__storeI64(0 + 436048, 1);
__storeI64(0 + 436056, 0);
__storeI32(0 + 436032, 2);
break 2;
} while (false);
$t16 = __loadI64(0 + 436040);
$l8 = $t16;
$t17 = ($l8 === 0);
if ($t17) { break 6; }
$l9 = ($l8 & 0xFFFFFFFF);
} while (false);
$l10 = 0;
$l11 = 0;
$t18 = __loadI64((($l9 + 56) & 0xFFFFFFFF));
$t19 = ($t18 !== 5210476010630239315);
if ($t19) { break 7; }
$t20 = __loadI64($l9);
$l12 = $t20;
$t21 = ($l12 === 0);
if ($t21) { break 5; }
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t22 = __loadI64(0 + 436056);
$l10 = $t22;
$l3 = $l10 & 4294967295;
$t23 = ($l3 !== 0);
if ($t23) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = __loadI64(0 + 436048);
$l3 = $t24;
$t25 = !__ltu64($l3, $l12);
if ($t25) { break 9; }
$t26 = __loadI64(0 + 436048);
$l11 = $t26;
__storeI64(0 + 436048, (($l11 === $l3)) ? (__add64($l3, 1)) : $l11);
$t27 = ($l11 !== $l3);
if ($t27) { continue 1; }
break;
}
$t28 = ($l3 === 0);
if ($t28) { break 8; }
$l11 = __add64($l8, ($l3 << (6 & 63)));
break 3;
} while (false);
$l11 = __add64($l8, ($l3 << (6 & 63)));
$t29 = __ltu64($l11, $l8);
if ($t29) { break 4; }
$l13 = __add64($l11, 48);
$t30 = __ltu64($l13, $l11);
if ($t30) { break 5; }
$t31 = __loadI6432U((($l13 & 0xFFFFFFFF)));
$t32 = __loadI64(0 + 436056);
$l13 = $t32;
$l7 = (int)(($l13 === $l10));
__storeI64(0 + 436056, ($l7) ? (__add64((($l10 & -4294967296) | $t31), 4294967296)) : $l13);
$t33 = ($l7 === 0);
if ($t33) { continue 1; }
break;
}
} while (false);
$t34 = ((int)(__ltu64($l11, $l8))) & 1;
if ($t34) { break 4; }
$l10 = 0;
do {
$t35 = __loadI64((($l11 & 0xFFFFFFFF)));
$l11 = __shru64($t35, 16);
$t36 = ($l11 !== 0);
if ($t36) { break 1; }
$t37 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l11 = $t37;
$t38 = ($l11 !== 0);
if ($t38) { break 1; }
$t39 = F1822::run($l8);
$l11 = ($t39 << (20 & 63)) | 1;
} while (false);
$t40 = (($l11 & 1048575) === 0);
if ($t40) { break 6; }
$l10 = $l3;
break 7;
} while (false);
$t41 = __loadI64($l0 + 440);
$l3 = $t41;
__copy($__bloodpdfEngineM, ($l0 + 752) & 0xFFFFFFFF, ($l0 + 448) & 0xFFFFFFFF, 304);
$l7 = 1;
break 7;
} while (false);
F38::run(137618537, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(137618537, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(210963326, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 0;
} while (false);
$l11 = 0;
} while (false);
do {
$t42 = ($l10 !== 0);
if ($t42) { break 1; }
$l3 = __add64($l6, -8);
$t43 = __ltu64($l6, $l3);
if ($t43) { break 3; }
$t44 = __loadI32((($l3 & 0xFFFFFFFF)));
F15::run($t44);
$t45 = __loadI64($l0 + 440);
$l3 = $t45;
__copy($__bloodpdfEngineM, ($l0 + 752) & 0xFFFFFFFF, ($l0 + 448) & 0xFFFFFFFF, 304);
$l7 = 1;
break 2;
} while (false);
$l7 = ($l6 & 0xFFFFFFFF);
__storeI64($l7 + 24, 8);
__storeI64($l7 + 16, 312);
__storeI64($l7 + 8, $l11);
__storeI64($l7, 4777280506599853908);
$t46 = (1 === 0);
if ($t46) { break 3; }
__copy($__bloodpdfEngineM, ((__add64($l6, 32)) & 0xFFFFFFFF), ($l0 + 440) & 0xFFFFFFFF, 312);
$l7 = 0;
$l3 = 0;
$t47 = __loadI64(0 + 436040);
$l8 = $t47;
$t48 = ($l8 === 0);
if ($t48) { break 1; }
$l9 = ($l8 & 0xFFFFFFFF);
$t49 = __loadI64((($l9 + 56) & 0xFFFFFFFF));
$t50 = ($t49 !== 5210476010630239315);
if ($t50) { break 1; }
$t51 = __loadI64($l9);
$t52 = !__ltu64($l10, $t51);
if ($t52) { break 1; }
$l3 = __add64($l8, ($l10 << (6 & 63)));
$t53 = __ltu64($l3, $l8);
if ($t53) { break 4; }
$l8 = __add64($l3, 8);
$t54 = __ltu64($l8, $l3);
if ($t54) { break 5; }
__storeI64((($l8 & 0xFFFFFFFF)), $l6);
$l8 = __add64($l3, 16);
$t55 = __ltu64($l8, $l3);
if ($t55) { break 6; }
__storeI64((($l8 & 0xFFFFFFFF)), 312);
$l8 = __add64($l3, 24);
$t56 = __ltu64($l8, $l3);
if ($t56) { break 7; }
__storeI64((($l8 & 0xFFFFFFFF)), $l5);
$l8 = __add64($l3, 32);
$t57 = __ltu64($l8, $l3);
if ($t57) { break 8; }
__storeI64((($l8 & 0xFFFFFFFF)), $l4);
$l8 = __add64($l3, 40);
$t58 = __ltu64($l8, $l3);
if ($t58) { break 9; }
__storeI64((($l8 & 0xFFFFFFFF)), 437312);
$l8 = __add64($l3, 48);
$t59 = __ltu64($l8, $l3);
if ($t59) { break 10; }
__storeI64((($l8 & 0xFFFFFFFF)), 8);
$l8 = __add64($l3, 56);
$t60 = __ltu64($l8, $l3);
if ($t60) { break 11; }
__storeI64((($l8 & 0xFFFFFFFF)), 4777280506599853908);
$t61 = ($l3 & 0xFFFFFFFF);
$l3 = $l11 << (16 & 63);
__storeI64($t61, $l3 | 1);
$l3 = $l3 | $l10;
} while (false);
__storeI64($l0 + 128, $l3);
__storeI328($l0 + 120, $l7);
__copy($__bloodpdfEngineM, ($l0 + 136) & 0xFFFFFFFF, ($l0 + 752) & 0xFFFFFFFF, 304);
do {
$t62 = ($l7 === 0);
if ($t62) { break 1; }
F1823::run(($l0 + 120) & 0xFFFFFFFF);
$l3 = 0;
} while (false);
do {
$t63 = __loadI32(0 + 437384);
$t64 = ($t63 === 0);
if ($t64) { break 1; }
do {
do {
$t65 = __loadI32(0 + 435712);
$t66 = $t65;
if ($t66) { break 1; }
__storeI64(0 + 435720, $l2);
break 2;
} while (false);
F49::run($l2);
} while (false);
$t67 = $l1;
if ($t67) { break 1; }
F50::run();
} while (false);
$t68 = __loadI32($l0 + 24);
F52::run($t68);
do {
$t69 = __loadI64(0 + 437088);
$t70 = __loadI64($l0 + 16);
$l11 = $t70;
$t71 = ($t69 === $l11);
if ($t71) { break 1; }
__storeI64(0 + 437088, $l11);
} while (false);
$__bloodpdfEngineG0 = ($l0 + 1056) & 0xFFFFFFFF;
$s0 = $l3;
return $s0;
} while (false);
F38::run(552677431, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(196481444, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1949917047, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1949917047, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1949917047, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1949917047, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1949917047, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1949917047, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1949917047, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1949917047, 76);
throw new \RuntimeException('wasm trap: unreachable');
}
}
