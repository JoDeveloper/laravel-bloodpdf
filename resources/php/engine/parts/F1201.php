<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1201 {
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
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
$t0 = ($l2 >= (0.0));
if ($t0) { break 1; }
$t1 = __loadI328U($l0 + 3662);
$t2 = $t1 & 1;
if ($t2) { break 1; }
$t3 = __loadI328U($l1 + 148);
$t4 = $t3;
if ($t4) { break 1; }
$t5 = __loadI328U($l1 + 149);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = __loadF64($l1 + 72);
$t8 = __loadF64($l1 + 56);
$t9 = ($t7 >= ($t8 + (-0.01)));
if ($t9) { break 1; }
do {
do {
do {
do {
$t10 = __loadI64($l0 + 264);
$l5 = $t10;
$t11 = __loadI32($l1 + 140);
$l6 = $t11;
$t12 = !__ltu64($l6, $l5);
if ($t12) { break 1; }
$t13 = __loadI32($l0 + 256);
$l7 = $t13;
$l6 = ($l7 + (__mul32($l6, 3128))) & 0xFFFFFFFF;
$t14 = __loadI328U((($l6 + 1488) & 0xFFFFFFFF));
$t15 = $t14;
if ($t15) { break 5; }
$t16 = __loadI328U($l6 + 336);
$t17 = $t16;
if ($t17) { break 5; }
F511::run($l3, ($l6 + 2024) & 0xFFFFFFFF, $l2);
$t18 = __loadI64($l3);
$t19 = ($t18 !== 0);
if ($t19) { break 5; }
$t20 = __loadI328U((($l6 + 3035) & 0xFFFFFFFF));
$t21 = (($t20 & 30) === 6);
if ($t21) { break 4; }
$l6 = 4294967295;
do {
$t22 = __loadI64($l0 + 1624);
$l8 = $t22;
$t23 = __loadI32($l1 + 136);
$l1 = $t23;
$t24 = !__ltu64($l1, $l8);
if ($t24) { break 1; }
$t25 = __loadI32($l0 + 1616);
$t26 = __loadI32((((($t25 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l6 = $t26;
} while (false);
$l9 = ($l5 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l6 === 4294967295);
if ($t27) { break 6; }
$l5 = $l6;
$t28 = !__ltu64($l5, $l8);
if ($t28) { break 3; }
do {
$t29 = __loadI32($l0 + 1616);
$l1 = ($t29 + (__mul32($l6, 28))) & 0xFFFFFFFF;
$t30 = __loadI328U((($l1 + 26) & 0xFFFFFFFF));
$t31 = ($t30 !== 1);
if ($t31) { break 1; }
$l10 = 0;
do {
$t32 = __loadI64($l0 + 1424);
$t33 = !__ltu64($l5, $t32);
if ($t33) { break 1; }
$t34 = __loadI32($l0 + 1416);
$t35 = __loadI32((($t34 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t35;
} while (false);
$t36 = ($l10 >= $l9);
if ($t36) { break 5; }
$t37 = __loadI328U((((($l7 + (__mul32($l10, 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t38 = (($t37 & 30) === 6);
if ($t38) { break 6; }
} while (false);
$t39 = __loadI32((($l1 + 8) & 0xFFFFFFFF));
$l6 = $t39;
continue 1;
}
} while (false);
F48::run(417701530, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(417701530, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(417701530, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
}
}
