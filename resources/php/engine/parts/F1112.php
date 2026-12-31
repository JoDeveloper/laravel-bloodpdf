<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1112 {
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
$l14 = 0.0;
$l15 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F64::run(($l3 + 104) & 0xFFFFFFFF, $l1);
$l4 = 0;
$t0 = __loadI64($l3 + 120);
$l5 = $t0;
$t1 = __loadI64($l3 + 112);
$l6 = $t1;
$t2 = __loadI32($l3 + 104);
$l7 = $t2;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l7 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l6 === $l8);
if ($t3) { break 6; }
$t4 = __loadF64($l2);
$t5 = __loadF64($l2 + 8);
$t6 = __loadF64($l2 + 16);
$t7 = __loadF64($l2 + 24);
F74::run(($l3 + 72) & 0xFFFFFFFF, $l1, $t4, $t5, $t6, $t7);
do {
do {
$t8 = __loadI328U($l3 + 72);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
$t10 = __loadF64($l3 + 88);
$l14 = $t10;
$t11 = __loadF64($l3 + 80);
$l15 = $t11;
$t12 = __loadI328U($l3 + 96);
$t13 = ($t12 + 4294967295) & 0xFFFFFFFF;
if ($t13 === 0) { break 2; } elseif ($t13 === 1) { break 4; } elseif ($t13 === 2) { break 5; } else { break 1; }
} while (false);
$l8 = __add64($l8, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t14 = __ltu64($l11, $l12);
if ($t14) { break 1; }
$t15 = ($l11 === -1);
if ($t15) { break 8; }
F68::run(($l3 + 24) & 0xFFFFFFFF, $l13, $l11, $l12, 8, 2052502799);
$t16 = __loadI32($l3 + 24);
$l13 = $t16;
$t17 = __loadI64($l3 + 32);
$l12 = $t17;
} while (false);
__storeF64((($l13 + (((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), (($l15 < (0.0))) ? (0.0) : $l15);
$l11 = __add64($l11, 1);
$l1 = 0;
$t18 = __ltu64($l9, $l10);
if ($t18) { break 4; }
$l1 = 0;
$t19 = ($l9 !== -1);
if ($t19) { break 3; }
F44::run(1026251399, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t20 = __ltu64($l11, $l12);
if ($t20) { break 1; }
$t21 = ($l11 === -1);
if ($t21) { break 8; }
F68::run(($l3 + 40) & 0xFFFFFFFF, $l13, $l11, $l12, 8, 2052502799);
$t22 = __loadI32($l3 + 40);
$l13 = $t22;
$t23 = __loadI64($l3 + 48);
$l12 = $t23;
} while (false);
__storeI64((($l13 + (((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
$l1 = 0;
do {
$t24 = ($l14 < (0.0));
if ($t24) { break 1; }
$t25 = F1024::run($l14);
$l1 = $t25;
} while (false);
$l11 = __add64($l11, 1);
$t26 = __ltu64($l9, $l10);
if ($t26) { break 3; }
$t27 = ($l9 !== -1);
if ($t27) { break 2; }
F44::run(1026251399, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t28 = __ltu64($l11, $l12);
if ($t28) { break 1; }
$t29 = ($l11 === -1);
if ($t29) { break 8; }
F68::run(($l3 + 56) & 0xFFFFFFFF, $l13, $l11, $l12, 8, 2052502799);
$t30 = __loadI32($l3 + 56);
$l13 = $t30;
$t31 = __loadI64($l3 + 64);
$l12 = $t31;
} while (false);
__storeF64((($l13 + (((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
$l11 = __add64($l11, 1);
$t32 = F1024::run($l14);
$l1 = $t32;
$t33 = __ltu64($l9, $l10);
if ($t33) { break 2; }
$t34 = ($l9 === -1);
if ($t34) { break 8; }
} while (false);
F68::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l9, $l10, 2, 2052502799);
$t35 = __loadI32($l3 + 8);
$l4 = $t35;
$t36 = __loadI64($l3 + 16);
$l10 = $t36;
} while (false);
$l8 = __add64($l8, 1);
__storeI3216((($l4 + (((($l9 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
$l9 = __add64($l9, 1);
continue 2;
} while (false);
break;
}
F69::run($l7, $l6, $l5);
__storeI64($l0 + 40, $l10);
__storeI64($l0 + 32, $l9);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l4);
__storeI64($l0 + 16, $l12);
__storeI64($l0 + 8, $l11);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l13);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
return;
} while (false);
F44::run(1026251399, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1026251399, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1026251399, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1026251399, 71);
throw new \RuntimeException('wasm trap: unreachable');
}
}
