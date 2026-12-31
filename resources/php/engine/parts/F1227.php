<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1227 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
do {
$t0 = __loadI64($l1 + 16);
$l6 = $t0;
$t1 = __loadI64($l1 + 8);
$l7 = (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t1;
$t2 = ($l7 !== 0);
if ($t2) { break 1; }
$l8 = 0;
$l9 = 309776;
$l7 = 0;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t3 = $l2 & 255;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 1; } elseif ($t3 === 2) { break 2; } elseif ($t3 === 3) { break 2; } elseif ($t3 === 4) { break 3; } else { break 2; }
} while (false);
$l10 = 0;
$l5 = $l7;
$t4 = __loadI32($l1);
$l8 = (($l6 < -6917529027641081856)) ? $l1 : $t4;
$l9 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l5 === 0);
if ($t5) { break 2; }
do {
do {
$t6 = __loadI328U($l9);
$l2 = ($t6 + 4294967287) & 0xFFFFFFFF;
$t7 = ($l2 <= 23);
if ($t7) { break 1; }
$l10 = 0;
break 2;
} while (false);
do {
$t8 = ($l2 === 23);
if ($t8) { break 1; }
$l10 = 0;
$t9 = ((((1 << ($l2 & 31)) & 0xFFFFFFFF) & 27) === 0);
if ($t9) { break 2; }
break 11;
} while (false);
$l2 = $l10 & 1;
$l10 = 1;
$t10 = $l2;
if ($t10) { break 10; }
} while (false);
$l5 = __add64($l5, -1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t11 = __loadI64($l1 + 16);
$l7 = $t11;
__storeI64($l4 + 88, $l7);
$t12 = __loadI64($l1 + 8);
__storeI64($l4 + 80, $t12);
$t13 = __loadI64($l1);
__storeI64($l4 + 72, $t13);
do {
do {
$t14 = ($l7 > 0);
if ($t14) { break 1; }
$t15 = ($l7 !== -5764607523034234880);
if ($t15) { break 2; }
} while (false);
F179::run(($l4 + 72) & 0xFFFFFFFF);
$t16 = __loadI64($l4 + 88);
$l7 = $t16;
} while (false);
$t17 = __loadI64($l4 + 80);
$l5 = $t17;
$t18 = __loadI32($l4 + 76);
$l8 = $t18;
$t19 = __loadI32($l4 + 72);
$l9 = $t19;
break 8;
} while (false);
$l5 = $l7;
$t20 = __loadI32($l1);
$l10 = (($l6 < -6917529027641081856)) ? $l1 : $t20;
$l8 = $l10;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l5 === 0);
if ($t21) { break 2; }
$l5 = __add64($l5, -1);
$t22 = __loadI328U($l8);
$l9 = $t22;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t23 = (($l9 & 251) !== 9);
if ($t23) { continue 1; }
break;
}
F520::run(($l4 + 144) & 0xFFFFFFFF, $l7);
$l8 = (1 << (($l2 & 255) & 31)) & 0xFFFFFFFF;
$t24 = $l8 & 44;
if ($t24) { break 2; }
$t25 = (($l8 & 3) === 0);
if ($t25) { break 4; }
break 5;
} while (false);
$t26 = __loadI64($l1 + 16);
$l7 = $t26;
__storeI64($l4 + 64, $l7);
$t27 = __loadI64($l1 + 8);
__storeI64($l4 + 56, $t27);
$t28 = __loadI64($l1);
__storeI64($l4 + 48, $t28);
do {
do {
$t29 = ($l7 > 0);
if ($t29) { break 1; }
$t30 = ($l7 !== -5764607523034234880);
if ($t30) { break 2; }
} while (false);
F179::run(($l4 + 48) & 0xFFFFFFFF);
$t31 = __loadI64($l4 + 64);
$l7 = $t31;
} while (false);
$t32 = __loadI64($l4 + 56);
$l5 = $t32;
$t33 = __loadI32($l4 + 52);
$l8 = $t33;
$t34 = __loadI32($l4 + 48);
$l9 = $t34;
break 8;
} while (false);
$l5 = 0;
do {
$t35 = ($l3 <= (0.0));
if ($t35) { break 1; }
$t36 = F1217::run($l3);
$l5 = __sat_u64($t36);
} while (false);
do {
$t37 = __loadI328S($l10);
$t38 = (__s32($t37) < __s32(4294967232));
if ($t38) { break 1; }
$l11 = 0;
__storeI64($l4 + 136, 0);
__storeI64($l4 + 128, $l7);
__storeI32($l4 + 120, $l10);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t39 = F112::run(($l4 + 120) & 0xFFFFFFFF);
$l9 = $t39;
$t40 = ($l9 + 4294967287) & 0xFFFFFFFF;
if ($t40 === 0) { break 3; } elseif ($t40 === 1) { break 2; } elseif ($t40 === 2) { break 6; } elseif ($t40 === 3) { break 6; } elseif ($t40 === 4) { break 1; } else { break 4; }
} while (false);
F88::run(($l4 + 144) & 0xFFFFFFFF, 10);
$l8 = 1;
$l11 = 0;
continue 6;
} while (false);
$l9 = $l8 & 1;
$l8 = 0;
$t41 = $l9;
if ($t41) { continue 5; }
F88::run(($l4 + 144) & 0xFFFFFFFF, 10);
$l8 = 0;
$l11 = 0;
continue 5;
} while (false);
$l8 = 0;
$t42 = ($l5 === 0);
if ($t42) { continue 4; }
$l6 = __sub64($l5, (__remu64($l11, $l5)));
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t43 = !__ltu64($l7, $l6);
if ($t43) { break 2; }
F88::run(($l4 + 144) & 0xFFFFFFFF, 32);
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$l7 = __add64($l11, $l6);
$t44 = __ltu64($l7, $l11);
if ($t44) { break 2; }
$l8 = 0;
$l11 = $l7;
continue 4;
} while (false);
$t45 = ($l9 !== 1114112);
if ($t45) { break 2; }
break 7;
} while (false);
F38::run(823519814, 245);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1299::run(($l4 + 144) & 0xFFFFFFFF, $l9);
$l11 = __add64($l11, 1);
$t46 = ($l11 === 0);
if ($t46) { break 7; }
$l8 = 0;
continue 1;
}
} while (false);
F46::run(823519814, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F520::run(($l4 + 144) & 0xFFFFFFFF, $l7);
$t47 = __loadI32($l1);
$l10 = (($l6 < -6917529027641081856)) ? $l1 : $t47;
} while (false);
$t48 = __loadI328S($l10);
$t49 = (__s32($t48) < __s32(4294967232));
if ($t49) { break 2; }
__storeI64($l4 + 112, 0);
__storeI64($l4 + 104, $l7);
__storeI32($l4 + 96, $l10);
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t50 = F112::run(($l4 + 96) & 0xFFFFFFFF);
$l2 = $t50;
$t51 = ($l2 + 4294967287) & 0xFFFFFFFF;
if ($t51 === 0) { break 5; } elseif ($t51 === 1) { break 4; } elseif ($t51 === 2) { break 2; } elseif ($t51 === 3) { break 5; } elseif ($t51 === 4) { break 3; } else { break 1; }
} while (false);
$t52 = ($l2 === 32);
if ($t52) { break 4; }
$t53 = ($l2 === 1114112);
if ($t53) { break 7; }
} while (false);
F1299::run(($l4 + 144) & 0xFFFFFFFF, $l2);
$l9 = 0;
continue 5;
} while (false);
F88::run(($l4 + 144) & 0xFFFFFFFF, 10);
$l9 = 1;
$l8 = 1;
continue 3;
} while (false);
$l8 = 1;
$l2 = $l9 & 1;
$l9 = 0;
$t54 = $l2;
if ($t54) { continue 2; }
F88::run(($l4 + 144) & 0xFFFFFFFF, 10);
$l9 = 0;
continue 2;
} while (false);
$l2 = $l8 & 1;
$l9 = 0;
$l8 = 1;
$t55 = $l2;
if ($t55) { continue 1; }
F88::run(($l4 + 144) & 0xFFFFFFFF, 32);
$l9 = 0;
$l8 = 1;
continue 1;
}
break;
}
} while (false);
F567::run($l4, ($l4 + 144) & 0xFFFFFFFF);
$t56 = __loadI64($l4 + 16);
$l7 = $t56;
$t57 = __loadI64($l4 + 8);
$l5 = $t57;
$t58 = __loadI32($l4 + 4);
$l8 = $t58;
$t59 = __loadI32($l4);
$l9 = $t59;
break 4;
} while (false);
F46::run(823519814, 271);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(823519814, 259);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F520::run(($l4 + 176) & 0xFFFFFFFF, $l7);
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = ($l7 === 0);
if ($t60) { break 2; }
$l9 = 0;
do {
do {
$t61 = __loadI328U($l8);
$l2 = $t61;
$l10 = ($l2 + 4294967287) & 0xFFFFFFFF;
$t62 = ($l10 > 23);
if ($t62) { break 1; }
$t63 = ((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t63) { break 1; }
$l9 = 1;
$l2 = 32;
$t64 = $l1 & 1;
if ($t64) { break 2; }
} while (false);
F88::run(($l4 + 176) & 0xFFFFFFFF, $l2);
} while (false);
$l7 = __add64($l7, -1);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l1 = $l9;
continue 1;
}
} while (false);
F567::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
$t65 = __loadI64($l4 + 40);
$l7 = $t65;
$t66 = __loadI64($l4 + 32);
$l5 = $t66;
$t67 = __loadI32($l4 + 28);
$l8 = $t67;
$t68 = __loadI32($l4 + 24);
$l9 = $t68;
} while (false);
__storeI32($l0, $l9);
__storeI32($l0 + 4, $l8);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
}
}
