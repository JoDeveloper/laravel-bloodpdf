<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1729 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l14 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
do {
do {
$t0 = (($l11 & 1) === 0);
if ($t0) { break 1; }
$l15 = $l4;
break 2;
} while (false);
$l16 = (__ltu64($l3, $l4)) ? $l4 : $l3;
$l15 = (__ltu64($l4, $l5)) ? $l5 : $l4;
$l11 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t1 = ($l15 === $l4);
if ($t1) { break 1; }
$t2 = ($l16 === $l4);
if ($t2) { break 2; }
$t3 = __loadI32($l11);
$t4 = ($t3 === 32);
if ($t4) { break 3; }
$l15 = $l4;
} while (false);
$l4 = (__ltu64($l15, $l5)) ? $l15 : $l5;
$l11 = ((((((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t5 = __ltu64($l15, $l5);
if ($t5) { break 1; }
$l5 = $l4;
break 7;
} while (false);
$l5 = __add64($l5, -1);
$t6 = !__ltu64($l5, $l3);
if ($t6) { break 5; }
$t7 = __loadI32($l11);
$l17 = $t7;
$l11 = ($l11 + 4294967292) & 0xFFFFFFFF;
$t8 = ($l17 === 32);
if ($t8) { continue 1; }
break;
}
$l5 = __add64($l5, 1);
break 5;
} while (false);
F41::run(1786211179, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
F41::run(1786211179, 36);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = 0.0;
$t9 = __loadF64($l8 + 2648);
$l19 = $t9;
$t10 = __loadI328U($l8 + 2916);
$l20 = ((int)(($l19 == (0.0)))) & ((int)(($t10 !== 1)));
$l21 = (__ltu64($l3, $l15)) ? $l15 : $l3;
$l16 = (__ltu64($l15, $l5)) ? $l5 : $l15;
$t11 = __loadF64($l8 + 2656);
$l22 = $t11;
$l23 = 0;
$l4 = $l15;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l16 === $l4);
if ($t12) { break 2; }
$t13 = ($l21 === $l4);
if ($t13) { break 4; }
$l4 = __add64($l4, 1);
$t14 = __loadI32($l11);
$l17 = $t14;
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$t15 = F186::run($l17);
$t16 = $t15 & 1;
if ($t16) { continue 1; }
break;
}
do {
$t17 = ($l23 === 0);
if ($t17) { break 1; }
$t18 = F1282::run($l0, $l1, $l23, $l17, $l6, $l20);
$l18 = $l18 + $t18;
} while (false);
$t19 = F1281::run($l0, $l1, $l17, $l6, $l20);
$l18 = $l18 + ($l19 + $t19);
$l18 = (($l17 === 32)) ? ($l22 + $l18) : $l18;
$l23 = $l17;
continue 2;
} while (false);
break;
}
do {
$t20 = (($l12 & 1) === 0);
if ($t20) { break 1; }
$t21 = F1281::run($l0, $l1, 45, $l6, $l20);
$l18 = $l18 + ($l19 + $t21);
} while (false);
do {
$t22 = (((int)(($l7 > (0.0)))) === 0);
if ($t22) { break 1; }
$t23 = __loadI328U($l8 + 2868);
$t24 = (($t23 & 255) !== 3);
if ($t24) { break 1; }
$t25 = $l9 & 1;
if ($t25) { break 1; }
$t26 = $l10 & 1;
if ($t26) { break 1; }
$l4 = __sub64($l16, $l15);
$l3 = __sub64($l21, $l15);
$l11 = ($l2 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l24 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l4 === 0);
if ($t27) { break 2; }
$t28 = ($l3 === 0);
if ($t28) { break 5; }
$l4 = __add64($l4, -1);
$l3 = __add64($l3, -1);
$t29 = __loadI32($l11);
$l24 = __add64($l24, (((int)(($t29 === 32)))));
$l11 = ($l11 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t30 = (((int)(($l7 > $l18))) === 0);
if ($t30) { break 1; }
$t31 = ($l24 === 0);
if ($t31) { break 1; }
$l6 = $l6 * (3.0);
$t32 = $l7 - $l18;
$l7 = __u64tof($l24);
$l19 = __fdiv($t32, $l7);
$l6 = (($l19 > $l6)) ? $l6 : $l19;
$l22 = $l22 + $l6;
$l18 = $l18 + ($l6 * $l7);
} while (false);
$l4 = __sub64($l5, $l15);
$t33 = __ltu64($l5, $l4);
if ($t33) { break 3; }
$t34 = ($l4 <= -1);
if ($t34) { break 4; }
F520::run(($l14 + 48) & 0xFFFFFFFF, ($l4 << (1 & 63)) | 1);
$l4 = __sub64($l16, $l15);
$l3 = __sub64($l21, $l15);
$l11 = ($l2 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l4 === 0);
if ($t35) { break 2; }
$t36 = ($l3 === 0);
if ($t36) { break 7; }
do {
$t37 = __loadI32($l11);
$l17 = $t37;
$t38 = ($l17 === 173);
if ($t38) { break 1; }
$t39 = ($l17 === 8203);
if ($t39) { break 1; }
$t40 = ($l17 === 8288);
if ($t40) { break 1; }
F1299::run(($l14 + 48) & 0xFFFFFFFF, (($l17 < 1114112)) ? ((((($l17 + 4294909952) & 0xFFFFFFFF) < 4294965248)) ? $l17 : 65533) : 65533);
} while (false);
$l4 = __add64($l4, -1);
$l3 = __add64($l3, -1);
$l11 = ($l11 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t41 = (($l12 & 1) === 0);
if ($t41) { break 1; }
F88::run(($l14 + 48) & 0xFFFFFFFF, 45);
} while (false);
F567::run(($l14 + 24) & 0xFFFFFFFF, ($l14 + 48) & 0xFFFFFFFF);
$t42 = __loadI32($l13);
$l11 = $t42;
$t43 = __loadI64($l14 + 40);
$l3 = $t43;
$t44 = __loadI64($l14 + 32);
$l16 = $t44;
$t45 = __loadI32($l14 + 24);
$l17 = $t45;
do {
$t46 = __loadI64($l13 + 8);
$l4 = $t46;
$t47 = __loadI64($l13 + 16);
$l21 = $t47;
$t48 = __ltu64($l4, $l21);
if ($t48) { break 1; }
F68::run(($l14 + 8) & 0xFFFFFFFF, $l11, $l4, $l21, 48, 3572422359);
$t49 = __loadI32($l14 + 8);
$l11 = $t49;
$t50 = __loadI64($l14 + 16);
$l21 = $t50;
__storeI64($l13, 0);
__storeI64($l13 + 16, $l21);
__storeI32($l13, $l11);
} while (false);
__storeI64($l13 + 8, __add64($l4, 1));
$l11 = ($l11 + (__mul32((($l4 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
__storeI328($l11 + 41, $l10 & 1);
__storeI328($l11 + 40, $l9 & 1);
__storeF64($l11 + 32, $l22);
__storeF64($l11 + 24, $l18);
__storeI64($l11 + 16, $l3);
__storeI64($l11 + 8, $l16);
__storeI32($l11 + 4, 0);
__storeI32($l11, $l17);
$__bloodpdfEngineG0 = ($l14 + 80) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1296537348, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1713374520, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(271339688, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(271339688, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(271339688, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
