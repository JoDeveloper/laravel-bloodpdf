<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1190 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l15 = 0;
$l16 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 120, 0);
__storeI64($l3 + 112, 0);
__storeI64($l3 + 104, 0);
__storeI64($l3 + 96, 0);
F68::run(($l3 + 56) & 0xFFFFFFFF, 0, 0, 0, 4, 969747469);
$t0 = __loadI64($l3 + 64);
$l4 = $t0;
$t1 = __loadI32($l3 + 56);
$l5 = $t1;
__storeI32($l5, $l2);
$l6 = ($l1 + 192) & 0xFFFFFFFF;
$l7 = 1;
$l8 = 0;
$l9 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t2 = ($l7 === 0);
if ($t2) { break 1; }
$l11 = __add64($l7, -1);
$l7 = ($l5) ? $l11 : $l7;
$t3 = __loadI64($l1 + 152);
$l12 = $t3;
$t4 = __loadI32((($l5 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t4;
$t5 = !__ltu64($l2, $l12);
if ($t5) { continue 8; }
$t6 = __loadI32($l1 + 144);
$l13 = $t6;
$l2 = ($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t7 = __loadI32($l2 + 16);
$l14 = $t7;
$t8 = __loadI32($l2 + 12);
$l15 = $t8;
$t9 = __loadI328U($l2 + 26);
$t10 = $t9;
if ($t10 === 0) { break 3; } elseif ($t10 === 1) { break 3; } elseif ($t10 === 2) { break 2; } else { continue 8; }
} while (false);
do {
$t11 = ($l10 === 0);
if ($t11) { break 1; }
F70::run($l8);
} while (false);
do {
$t12 = ($l4 === 0);
if ($t12) { break 1; }
F70::run($l5);
} while (false);
F567::run($l3, ($l3 + 96) & 0xFFFFFFFF);
$t13 = __loadI64($l3 + 8);
$l7 = $t13;
$t14 = __loadI64($l3 + 16);
$l9 = $t14;
$t15 = __loadI32($l3);
__storeI32($l0, $t15);
__storeI64($l0 + 16, $l9);
__storeI64($l0 + 8, $l7);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
return;
} while (false);
$t16 = ($l14 === 0);
if ($t16) { continue 6; }
$l16 = $l14;
$l12 = __add64($l16, $l15);
$t17 = __loadI64($l1 + 208);
$l11 = $t17;
$t18 = __loadI64($l1 + 200);
$l2 = (int)(($l11 < -6917529027641081856));
$l11 = ($l2) ? ((__shru64($l11, 56)) & 31) : $t18;
$t19 = __ltu64($l11, $l12);
if ($t19) { continue 6; }
$t20 = __loadI32($l6);
$l14 = ($l2) ? $l6 : $t20;
$l2 = ($l14 + $l15) & 0xFFFFFFFF;
$t21 = __loadI328S($l2);
$t22 = (__s32($t21) <= __s32(4294967231));
if ($t22) { break 2; }
do {
$t23 = ($l12 === $l11);
if ($t23) { break 1; }
$t24 = __loadI328S((($l14 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t25 = (__s32($t24) <= __s32(4294967231));
if ($t25) { break 4; }
} while (false);
__storeI64($l3 + 88, -5764607523034234880);
__storeI64($l3 + 80, $l16);
__storeI32($l3 + 76, 0);
__storeI32($l3 + 72, $l2);
F89::run(($l3 + 96) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
continue 6;
} while (false);
$l9 = ($l8) ? 0 : $l9;
$l14 = ((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l15 = ($l14 + 4294967292) & 0xFFFFFFFF;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t26 = __loadI32($l2);
$l2 = $t26;
$t27 = ($l2 !== 4294967295);
if ($t27) { break 1; }
$l2 = ($l8 + $l15) & 0xFFFFFFFF;
$l14 = ((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = __add64($l7, $l11);
$t28 = ($l9 === $l11);
if ($t28) { break 7; }
$t29 = __loadI32($l2);
$l15 = $t29;
do {
$t30 = __ltu64($l12, $l4);
if ($t30) { break 1; }
F68::run(($l3 + 24) & 0xFFFFFFFF, $l5, $l12, $l4, 4, 969747469);
$t31 = __loadI32($l3 + 24);
$l5 = $t31;
$t32 = __loadI64($l3 + 32);
$l4 = $t32;
} while (false);
__storeI32((($l5 + $l14) & 0xFFFFFFFF), $l15);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
do {
$t33 = __ltu64($l9, $l10);
if ($t33) { break 1; }
F68::run(($l3 + 40) & 0xFFFFFFFF, $l8, $l9, $l10, 4, 969747469);
$t34 = __loadI32($l3 + 40);
$l8 = $t34;
$t35 = __loadI64($l3 + 48);
$l10 = $t35;
} while (false);
__storeI32((($l8 + $l14) & 0xFFFFFFFF), $l2);
$t36 = !__ltu64($l2, $l12);
if ($t36) { break 4; }
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
$l2 = ((($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F46::run(484873734, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(484873734, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(484873734, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l12;
continue 1;
}
}
}
