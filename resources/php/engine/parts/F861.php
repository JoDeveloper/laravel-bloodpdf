<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F861 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = (($l2 & 1) === 0);
if ($t0) { break 1; }
$t1 = $l3 & 1;
if ($t1) { break 2; }
} while (false);
$t2 = __loadI32($l1 + 84);
$t3 = __loadI32($l1 + 88);
$t4 = F850::run($t2, $t3, $l2, $l3, ($l0 + 3464) & 0xFFFFFFFF, ($l0 + 4304) & 0xFFFFFFFF);
__storeI64($l1 + 84, $t4);
} while (false);
__storeF64($l1 + 24, $l4);
do {
do {
$t5 = __loadI32($l1 + 92);
$l2 = $t5;
$t6 = ($l2 === 4294967295);
if ($t6) { break 1; }
$t7 = __loadI64($l0 + 4736);
$l6 = $t7;
$t8 = !__ltu64($l2, $l6);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 4728);
$l7 = $t9;
$t10 = __loadI328U((($l7 + (__mul32($l2, 672))) & 0xFFFFFFFF) + 112);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$t12 = __loadI64($l0 + 4440);
$t13 = __loadI32($l1 + 88);
$l3 = $t13;
$t14 = !__ltu64($l3, $t12);
if ($t14) { break 2; }
$t15 = __loadI32($l0 + 4432);
$l3 = ($t15 + (__mul32($l3, 96))) & 0xFFFFFFFF;
$t16 = __loadF64($l3 + 64);
$l8 = $t16;
$t17 = __loadF64($l3 + 80);
$t18 = __loadF64($l3 + 32);
$l9 = $t18;
$t19 = __loadF64($l3 + 48);
$l4 = ((($l4 - $l8) - $t17) - $l9) - $t19;
$l10 = (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
$t20 = __loadF64($l1 + 16);
$t21 = __loadF64($l3 + 88);
$l11 = $t21;
$t22 = __loadF64($l3 + 72);
$t23 = __loadF64($l3 + 56);
$l12 = $t23;
$t24 = __loadF64($l3 + 40);
$l4 = ((($t20 - $l11) - $t22) - $l12) - $t24;
$l4 = (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
$t25 = __loadF64($l1 + 8);
$l8 = $l9 + ($l8 + $t25);
$t26 = __loadF64($l1);
$l9 = $l12 + ($l11 + $t26);
do {
$t27 = __loadI64($l0 + 4744);
$t28 = ($t27 !== 0);
if ($t28) { break 1; }
__storeI64($l5 + 8, 0);
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l6);
__storeI32($l5 + 8, $l7);
F255::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 2085421369);
$t29 = __loadI32($l5 + 8);
$l7 = $t29;
__storeI32($l0 + 4728, $l7);
$t30 = __loadI64($l5 + 16);
__storeI64($l0 + 4736, $t30);
$t31 = __loadI64($l5 + 24);
__storeI64($l0 + 4744, $t31);
} while (false);
$l1 = ($l7 + (__mul32($l2, 672))) & 0xFFFFFFFF;
__storeF64($l1 + 144, $l10);
__storeF64($l1 + 136, $l4);
__storeF64($l1 + 128, $l8);
__storeF64($l1 + 120, $l9);
__storeI328($l1 + 112, 1);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1042710684, 57);
throw new \RuntimeException('wasm trap: unreachable');
}
}
