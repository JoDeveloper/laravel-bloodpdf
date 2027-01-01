<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1310 {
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
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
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
$l9 = 1097374;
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
break 10;
} while (false);
$l2 = $l10 & 1;
$l10 = 1;
$t10 = $l2;
if ($t10) { break 9; }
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
F73::run(($l4 + 72) & 0xFFFFFFFF);
$t16 = __loadI64($l4 + 88);
$l7 = $t16;
} while (false);
$t17 = __loadI64($l4 + 80);
$l5 = $t17;
$t18 = __loadI32($l4 + 76);
$l8 = $t18;
$t19 = __loadI32($l4 + 72);
$l9 = $t19;
break 7;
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
F97::run(($l4 + 144) & 0xFFFFFFFF, $l7);
$l8 = $l2 & 255;
$t24 = ($l8 > 5);
if ($t24) { break 4; }
$l8 = (1 << ($l8 & 31)) & 0xFFFFFFFF;
$t25 = $l8 & 44;
if ($t25) { break 2; }
$t26 = (($l8 & 3) === 0);
if ($t26) { break 4; }
break 5;
} while (false);
$t27 = __loadI64($l1 + 16);
$l7 = $t27;
__storeI64($l4 + 64, $l7);
$t28 = __loadI64($l1 + 8);
__storeI64($l4 + 56, $t28);
$t29 = __loadI64($l1);
__storeI64($l4 + 48, $t29);
do {
do {
$t30 = ($l7 > 0);
if ($t30) { break 1; }
$t31 = ($l7 !== -5764607523034234880);
if ($t31) { break 2; }
} while (false);
F73::run(($l4 + 48) & 0xFFFFFFFF);
$t32 = __loadI64($l4 + 64);
$l7 = $t32;
} while (false);
$t33 = __loadI64($l4 + 56);
$l5 = $t33;
$t34 = __loadI32($l4 + 52);
$l8 = $t34;
$t35 = __loadI32($l4 + 48);
$l9 = $t35;
break 7;
} while (false);
$l11 = 0;
$l5 = 0;
do {
$t36 = ($l3 <= (0.0));
if ($t36) { break 1; }
$t37 = F1210::run($l3);
$l5 = __sat_u64($t37);
} while (false);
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
$t38 = F658::run(($l4 + 120) & 0xFFFFFFFF);
$l9 = $t38;
$t39 = ($l9 + 4294967287) & 0xFFFFFFFF;
if ($t39 === 0) { break 3; } elseif ($t39 === 1) { break 2; } elseif ($t39 === 2) { break 6; } elseif ($t39 === 3) { break 6; } elseif ($t39 === 4) { break 1; } else { break 4; }
} while (false);
F99::run(($l4 + 144) & 0xFFFFFFFF, 10);
$l8 = 1;
$l11 = 0;
continue 6;
} while (false);
$l9 = $l8 & 1;
$l8 = 0;
$t40 = $l9;
if ($t40) { continue 5; }
F99::run(($l4 + 144) & 0xFFFFFFFF, 10);
$l8 = 0;
$l11 = 0;
continue 5;
} while (false);
$l8 = 0;
$t41 = ($l5 === 0);
if ($t41) { continue 4; }
$l6 = __sub64($l5, (__remu64($l11, $l5)));
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = !__ltu64($l7, $l6);
if ($t42) { break 2; }
F99::run(($l4 + 144) & 0xFFFFFFFF, 32);
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$l7 = __add64($l11, $l6);
$t43 = __ltu64($l7, $l11);
if ($t43) { break 2; }
$l8 = 0;
$l11 = $l7;
continue 4;
} while (false);
$t44 = ($l9 !== 1114112);
if ($t44) { break 2; }
break 6;
} while (false);
F45::run(823519814, 245);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F979::run(($l4 + 144) & 0xFFFFFFFF, $l9);
$l11 = __add64($l11, 1);
$t45 = ($l11 === 0);
if ($t45) { break 5; }
$l8 = 0;
continue 1;
}
} while (false);
F97::run(($l4 + 144) & 0xFFFFFFFF, $l7);
$t46 = __loadI32($l1);
$l10 = (($l6 < -6917529027641081856)) ? $l1 : $t46;
} while (false);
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
$t47 = F658::run(($l4 + 96) & 0xFFFFFFFF);
$l2 = $t47;
$t48 = ($l2 + 4294967287) & 0xFFFFFFFF;
if ($t48 === 0) { break 5; } elseif ($t48 === 1) { break 4; } elseif ($t48 === 2) { break 2; } elseif ($t48 === 3) { break 5; } elseif ($t48 === 4) { break 3; } else { break 1; }
} while (false);
$t49 = ($l2 === 32);
if ($t49) { break 4; }
$t50 = ($l2 === 1114112);
if ($t50) { break 7; }
} while (false);
F979::run(($l4 + 144) & 0xFFFFFFFF, $l2);
$l9 = 0;
continue 5;
} while (false);
F99::run(($l4 + 144) & 0xFFFFFFFF, 10);
$l9 = 1;
$l8 = 1;
continue 3;
} while (false);
$l8 = 1;
$l2 = $l9 & 1;
$l9 = 0;
$t51 = $l2;
if ($t51) { continue 2; }
F99::run(($l4 + 144) & 0xFFFFFFFF, 10);
$l9 = 0;
continue 2;
} while (false);
$l2 = $l8 & 1;
$l9 = 0;
$l8 = 1;
$t52 = $l2;
if ($t52) { continue 1; }
F99::run(($l4 + 144) & 0xFFFFFFFF, 32);
$l9 = 0;
$l8 = 1;
continue 1;
}
break;
}
} while (false);
F267::run($l4, ($l4 + 144) & 0xFFFFFFFF);
$t53 = __loadI64($l4 + 16);
$l7 = $t53;
$t54 = __loadI64($l4 + 8);
$l5 = $t54;
$t55 = __loadI32($l4 + 4);
$l8 = $t55;
$t56 = __loadI32($l4);
$l9 = $t56;
break 3;
} while (false);
F45::run(823519814, 259);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F97::run(($l4 + 168) & 0xFFFFFFFF, $l7);
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l7 === 0);
if ($t57) { break 2; }
$l9 = 0;
do {
do {
$t58 = __loadI328U($l8);
$l2 = $t58;
$l10 = ($l2 + 4294967287) & 0xFFFFFFFF;
$t59 = ($l10 > 23);
if ($t59) { break 1; }
$t60 = ((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t60) { break 1; }
$l9 = 1;
$l2 = 32;
$t61 = $l1 & 1;
if ($t61) { break 2; }
} while (false);
F99::run(($l4 + 168) & 0xFFFFFFFF, $l2);
} while (false);
$l7 = __add64($l7, -1);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l1 = $l9;
continue 1;
}
} while (false);
F267::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
$t62 = __loadI64($l4 + 40);
$l7 = $t62;
$t63 = __loadI64($l4 + 32);
$l5 = $t63;
$t64 = __loadI32($l4 + 28);
$l8 = $t64;
$t65 = __loadI32($l4 + 24);
$l9 = $t65;
} while (false);
__storeI32($l0, $l9);
__storeI32($l0 + 4, $l8);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
}
}
