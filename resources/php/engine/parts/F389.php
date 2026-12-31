<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F389 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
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
$l14 = __add64($l0, 1);
$t0 = ($l14 === 0);
if ($t0) { break 1; }
$l15 = 0.0;
$t1 = F866::run($l12, $l13, $l14, $l1);
$l14 = $t1;
$t2 = !__ltu64($l14, $l1);
if ($t2) { break 5; }
$t3 = !__ltu64($l0, $l11);
if ($t3) { break 2; }
$t4 = !__ltu64($l14, $l9);
if ($t4) { break 3; }
$l16 = ($l0 & 0xFFFFFFFF);
$t5 = __loadI328U((($l10 + $l16) & 0xFFFFFFFF));
$l17 = $t5;
$t6 = __loadI328U((($l8 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = F882::run($l17, $t6);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 5; }
$t9 = !__ltu64($l0, $l5);
if ($t9) { break 6; }
$t10 = !__ltu64($l0, $l3);
if ($t10) { break 7; }
$l16 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$t11 = __loadF64((($l4 + $l16) & 0xFFFFFFFF));
$l18 = $t11;
$t12 = __loadF64((($l2 + $l16) & 0xFFFFFFFF));
$l15 = $l18 - $t12;
$l15 = (($l15 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l15))[1]) & 9223372036854775807))) ? (0.0) : $l15) : (0.0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = F866::run($l12, $l13, __add64($l0, 1), $l1);
$l14 = $t13;
$t14 = !__ltu64($l14, $l1);
if ($t14) { break 6; }
$t15 = !__ltu64($l0, $l11);
if ($t15) { break 9; }
$t16 = !__ltu64($l14, $l9);
if ($t16) { break 10; }
$l16 = ($l14 & 0xFFFFFFFF);
$t17 = __loadI328U((($l8 + $l16) & 0xFFFFFFFF));
$t18 = F882::run($l17, $t17);
$t19 = (($t18 & 1) === 0);
if ($t19) { break 6; }
$t20 = !__ltu64($l14, $l3);
if ($t20) { break 11; }
$t21 = !__ltu64($l0, $l5);
if ($t21) { break 12; }
$l19 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$t22 = __loadF64((($l2 + $l19) & 0xFFFFFFFF));
$l20 = $t22;
$l18 = $l20 - $l18;
$l18 = (($l18 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l18))[1]) & 9223372036854775807))) ? (0.0) : $l18) : (0.0);
do {
$t23 = F866::run($l12, $l13, __add64($l14, 1), $l1);
$l0 = $t23;
$t24 = !__ltu64($l0, $l1);
if ($t24) { break 1; }
$t25 = !__ltu64($l14, $l11);
if ($t25) { break 14; }
$t26 = !__ltu64($l0, $l9);
if ($t26) { break 15; }
$t27 = __loadI328U((($l10 + $l16) & 0xFFFFFFFF));
$l17 = $t27;
$t28 = __loadI328U((($l8 + (($l0 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t29 = F882::run($l17, $t28);
$t30 = (($t29 & 1) === 0);
if ($t30) { break 1; }
$t31 = !__ltu64($l14, $l5);
if ($t31) { break 16; }
$t32 = __loadF64((($l4 + $l19) & 0xFFFFFFFF));
$t33 = $l15 + $l18;
$l18 = $t32;
$l15 = $l18 - $l20;
$l15 = $t33 + ((($l15 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l15))[1]) & 9223372036854775807))) ? (0.0) : $l15) : (0.0));
$l0 = $l14;
continue 2;
} while (false);
break;
}
$t34 = __ltu64($l14, $l7);
if ($t34) { break 4; }
F41::run(452605026, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(452605026, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(452605026, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(452605026, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t35 = __loadF64((($l6 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = ($l15 + $l18) + $t35;
} while (false);
$s0 = $l15;
return $s0;
} while (false);
F41::run(452605026, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(452605026, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(452605026, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(452605026, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(452605026, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(452605026, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(452605026, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(452605026, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(452605026, 106);
throw new \RuntimeException('wasm trap: unreachable');
}
}
