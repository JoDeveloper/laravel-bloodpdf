<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1530 {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = (((int)(($l2 === 0))) === 0);
if ($t0) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F1531::run(($l4 + 56) & 0xFFFFFFFF, $l1, $l2, $l3);
$l5 = ($l1 + 4) & 0xFFFFFFFF;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t1 = !__ltu64($l7, $l2);
if ($t1) { break 1; }
$l12 = __add64($l7, 1);
$l13 = ($l7 & 0xFFFFFFFF);
$l14 = ($l13 + 1) & 0xFFFFFFFF;
$l3 = ($l13 << (2 & 31)) & 0xFFFFFFFF;
$l15 = ($l5 + $l3) & 0xFFFFFFFF;
$l3 = ($l1 + $l3) & 0xFFFFFFFF;
$l16 = $l7;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l2 === $l16);
if ($t2) { break 2; }
$l17 = __add64($l16, 1);
$t3 = __loadI32($l3);
$t4 = F1529::run($t3);
$l18 = $t4 & 255;
$t5 = ($l18 > 16);
if ($t5) { break 3; }
$t6 = ((((1 << ($l18 & 31)) & 0xFFFFFFFF) & 128000) === 0);
if ($t6) { break 3; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l16 = $l17;
continue 1;
}
} while (false);
$t7 = __loadI64($l4 + 72);
$t8 = (((int)(($t7 === 0))) === 0);
if ($t8) { break 3; }
break 4;
} while (false);
$t9 = __loadI64($l4 + 64);
$l19 = $t9;
$t10 = !__ltu64($l16, $l19);
if ($t10) { break 5; }
$l16 = (__ltu64($l17, $l2)) ? $l2 : $l17;
$t11 = __loadI32($l4 + 56);
$l18 = $t11;
$l3 = ($l18 + $l14) & 0xFFFFFFFF;
$t12 = __loadI328U((($l18 + $l13) & 0xFFFFFFFF));
$l13 = $t12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t13 = __ltu64($l12, $l2);
if ($t13) { break 1; }
$l12 = $l16;
break 8;
} while (false);
$t14 = ($l19 === $l12);
if ($t14) { break 5; }
do {
$t15 = __loadI328U($l3);
$t16 = ($t15 === ($l13 & 255));
if ($t16) { break 1; }
$t17 = __loadI32($l15);
$t18 = F1529::run($t17);
$l14 = $t18 & 255;
$t19 = ($l14 > 16);
if ($t19) { break 8; }
$t20 = ((((1 << ($l14 & 31)) & 0xFFFFFFFF) & 128000) === 0);
if ($t20) { break 8; }
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
$t21 = __loadI64($l4 + 72);
$t22 = ($t21 === 0);
if ($t22) { break 2; }
} while (false);
$t23 = __loadI6432U($l4 + 56);
F70::run($t23);
} while (false);
$l20 = 0;
$l16 = $l8;
$l3 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t24 = ($l16 !== 0);
if ($t24) { break 1; }
$l5 = ($l11 + 4294967272) & 0xFFFFFFFF;
$l21 = ($l6 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l1 = $l20 & 255;
$t25 = ($l1 === 0);
if ($t25) { break 1; }
$l16 = 0;
break 2;
} while (false);
do {
$t26 = ($l9 === 0);
if ($t26) { break 1; }
F70::run($l6);
} while (false);
__storeI64($l0 + 16, $l10);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
break 9;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t27 = !__ltu64($l16, $l8);
if ($t27) { break 1; }
do {
$l15 = ($l16 & 0xFFFFFFFF);
$l13 = ($l6 + $l15) & 0xFFFFFFFF;
$t28 = __loadI328U($l13);
$t29 = ($t28 >= $l1);
if ($t29) { break 1; }
$l16 = __add64($l16, 1);
continue 4;
} while (false);
$l3 = $l13;
$l22 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t30 = ($l8 !== $l22);
if ($t30) { break 1; }
$l22 = $l8;
break 4;
} while (false);
$t31 = __loadI328U($l3);
$t32 = ($t31 < $l1);
if ($t32) { break 3; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l22 = __add64($l22, 1);
continue 1;
}
} while (false);
$l20 = ($l20 + 4294967295) & 0xFFFFFFFF;
continue 3;
} while (false);
do {
$l12 = __add64($l22, -1);
$t33 = __ltu64($l22, $l12);
if ($t33) { break 1; }
$l18 = ($l22 & 0xFFFFFFFF);
$l14 = ($l21 + $l18) & 0xFFFFFFFF;
$l3 = ($l11 + (__mul32($l15, 24))) & 0xFFFFFFFF;
$l15 = ($l5 + (__mul32($l18, 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t34 = __ltu64($l16, $l12);
if ($t34) { break 1; }
$l16 = $l22;
continue 4;
} while (false);
$t35 = __loadI64($l3);
$l17 = $t35;
$t36 = __loadI64($l15 + 16);
$l19 = $t36;
$t37 = __loadI64($l15 + 8);
$l7 = $t37;
$t38 = __loadI64($l15);
__storeI64($l3, $t38);
$t39 = __loadI64($l3 + 8);
$l2 = $t39;
__storeI64($l3 + 8, $l7);
$t40 = __loadI64($l3 + 16);
$l7 = $t40;
__storeI64($l3 + 16, $l19);
__storeI64($l15, $l17);
__storeI64($l15 + 8, $l2);
__storeI64($l15 + 16, $l7);
__storeI64($l4 + 48, $l7);
__storeI64($l4 + 40, $l2);
__storeI64($l4 + 32, $l17);
$t41 = __loadI328U($l13);
$l18 = $t41;
$t42 = __loadI328U($l14);
__storeI328($l13, $t42);
__storeI328($l14, $l18);
$l15 = ($l15 + 4294967272) & 0xFFFFFFFF;
$l14 = ($l14 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l12 = __add64($l12, -1);
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
break;
}
break;
}
F38::run(1775914420, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = __loadI328U($l3);
$l15 = $t43;
$l13 = $l20 & 255;
$l20 = (($l15 > $l13)) ? $l15 : $l13;
$l16 = __add64($l16, -1);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1775914420, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1775914420, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t44 = __ltu64($l8, $l10);
if ($t44) { break 1; }
$t45 = ($l8 === -1);
if ($t45) { break 2; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l11, $l8, $l10, 24, 3551828841);
$t46 = __loadI32($l4 + 16);
$l11 = $t46;
$t47 = __loadI64($l4 + 24);
$l10 = $t47;
} while (false);
$l15 = ($l8 & 0xFFFFFFFF);
$l3 = ($l11 + (__mul32($l15, 24))) & 0xFFFFFFFF;
__storeI328($l3 + 16, $l13 & 1);
__storeI64($l3 + 8, $l12);
__storeI64($l3, $l7);
do {
$t48 = __ltu64($l8, $l9);
if ($t48) { break 1; }
F68::run($l4, $l6, $l8, $l9, 1, 3551828841);
$t49 = __loadI32($l4);
$l6 = $t49;
$t50 = __loadI64($l4 + 8);
$l9 = $t50;
} while (false);
$l8 = __add64($l8, 1);
__storeI328((($l6 + $l15) & 0xFFFFFFFF), $l13);
$l7 = $l12;
continue 2;
} while (false);
break;
}
F44::run(1775914420, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
