<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F422 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l14 = 0.0;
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
$t0 = F728::run($l12, $l13, __add64($l0, 1), $l1);
$l15 = $t0;
$t1 = !__ltu64($l15, $l1);
if ($t1) { break 1; }
do {
do {
do {
$t2 = !__ltu64($l0, $l11);
if ($t2) { break 1; }
$t3 = !__ltu64($l15, $l9);
if ($t3) { break 2; }
$l16 = ($l0 & 0xFFFFFFFF);
$t4 = __loadI328U((($l10 + $l16) & 0xFFFFFFFF));
$l17 = $t4;
$t5 = __loadI328U((($l8 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = F737::run($l17, $t5);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 4; }
$t8 = !__ltu64($l0, $l5);
if ($t8) { break 5; }
$t9 = !__ltu64($l0, $l3);
if ($t9) { break 6; }
$l16 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$t10 = __loadF64((($l4 + $l16) & 0xFFFFFFFF));
$l18 = $t10;
$t11 = __loadF64((($l2 + $l16) & 0xFFFFFFFF));
$t12 = F152::run(0.0, $l18 - $t11);
$l14 = $t12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = F728::run($l12, $l13, __add64($l0, 1), $l1);
$l15 = $t13;
$t14 = !__ltu64($l15, $l1);
if ($t14) { break 5; }
$t15 = !__ltu64($l0, $l11);
if ($t15) { break 8; }
$t16 = !__ltu64($l15, $l9);
if ($t16) { break 9; }
$l16 = ($l15 & 0xFFFFFFFF);
$t17 = __loadI328U((($l8 + $l16) & 0xFFFFFFFF));
$t18 = F737::run($l17, $t17);
$t19 = (($t18 & 1) === 0);
if ($t19) { break 5; }
$t20 = !__ltu64($l15, $l3);
if ($t20) { break 10; }
$t21 = !__ltu64($l0, $l5);
if ($t21) { break 11; }
$l19 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$t22 = __loadF64((($l2 + $l19) & 0xFFFFFFFF));
$l20 = $t22;
$t23 = F152::run(0.0, $l20 - $l18);
$l18 = $t23;
do {
$t24 = F728::run($l12, $l13, __add64($l15, 1), $l1);
$l0 = $t24;
$t25 = !__ltu64($l0, $l1);
if ($t25) { break 1; }
$t26 = !__ltu64($l15, $l11);
if ($t26) { break 13; }
$t27 = !__ltu64($l0, $l9);
if ($t27) { break 14; }
$t28 = __loadI328U((($l10 + $l16) & 0xFFFFFFFF));
$l17 = $t28;
$t29 = __loadI328U((($l8 + (($l0 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t30 = F737::run($l17, $t29);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 1; }
$t32 = !__ltu64($l15, $l5);
if ($t32) { break 15; }
$t33 = __loadF64((($l4 + $l19) & 0xFFFFFFFF));
$t34 = $l14 + $l18;
$l18 = $t33;
$t35 = F152::run(0.0, $l18 - $l20);
$l14 = $t34 + $t35;
$l0 = $l15;
continue 2;
} while (false);
break;
}
$t36 = __ltu64($l15, $l7);
if ($t36) { break 3; }
F48::run(452605026, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = __loadF64((($l6 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = ($l14 + $l18) + $t37;
} while (false);
$s0 = $l14;
return $s0;
} while (false);
F48::run(452605026, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 106);
throw new \RuntimeException('wasm trap: unreachable');
}
}
