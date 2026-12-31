<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1996 {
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
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI64($l3 + 16);
$l5 = $t0;
$t1 = __loadI64($l3 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1;
$t2 = __loadI64($l1 + 16);
$l5 = $t2;
$t3 = __loadI64($l1 + 8);
$l7 = (int)(($l5 < -6917529027641081856));
$l8 = ($l7) ? ((__shru64($l5, 56)) & 31) : $t3;
$t4 = __loadI32($l1);
$l7 = ($l7) ? $l1 : $t4;
$l1 = ($l7 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
$l9 = __add64($l2, 2);
$t5 = __ltu64($l9, $l2);
if ($t5) { break 1; }
$l5 = __add64($l9, $l6);
$t6 = __ltu64($l5, $l9);
if ($t6) { break 2; }
do {
$t7 = !__ltu64($l8, $l5);
if ($t7) { break 1; }
$l2 = $l8;
break 10;
} while (false);
$t8 = __loadI328U($l1);
$t9 = ($t8 !== 60);
if ($t9) { break 10; }
$t10 = __loadI328U((($l1 + 1) & 0xFFFFFFFF));
$t11 = ($t10 !== 47);
if ($t11) { break 10; }
do {
$t12 = ($l9 === $l8);
if ($t12) { break 1; }
$t13 = __loadI328S((($l7 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t14 = (__s32($t13) <= __s32(4294967231));
if ($t14) { break 4; }
} while (false);
do {
$l10 = (int)(($l5 === $l8));
$t15 = $l10;
if ($t15) { break 1; }
$t16 = __loadI328S((($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t17 = (__s32($t16) <= __s32(4294967231));
if ($t17) { break 5; }
} while (false);
__storeI64($l4 + 24, -5764607523034234880);
__storeI64($l4 + 16, $l6);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, ($l7 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF);
$t18 = F674::run(($l4 + 8) & 0xFFFFFFFF, $l3);
$t19 = (($t18 & 1) === 0);
if ($t19) { break 10; }
do {
$t20 = ($l10 === 0);
if ($t20) { break 1; }
$l5 = $l8;
break 9;
} while (false);
$t21 = !__ltu64($l5, $l8);
if ($t21) { break 5; }
$t22 = __loadI328U((($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = $t22;
$l11 = ($l10 + 4294967287) & 0xFFFFFFFF;
$t23 = ($l11 <= 23);
if ($t23) { break 6; }
break 7;
} while (false);
F38::run(475190844, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(475190844, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(475190844, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(475190844, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(475190844, 62);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = ((1 << ($l11 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t24) { break 2; }
} while (false);
$t25 = ($l10 === 62);
if ($t25) { break 1; }
$t26 = ($l10 !== 47);
if ($t26) { break 3; }
} while (false);
$l1 = ($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l8 === $l5);
if ($t27) { break 2; }
$l5 = __add64($l5, 1);
$t28 = __loadI328U($l1);
$l7 = $t28;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t29 = ($l7 !== 62);
if ($t29) { continue 1; }
break;
}
$l8 = $l5;
} while (false);
__storeI64($l0 + 8, $l8);
__storeI64($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = __add64($l2, 1);
continue 1;
}
}
}
